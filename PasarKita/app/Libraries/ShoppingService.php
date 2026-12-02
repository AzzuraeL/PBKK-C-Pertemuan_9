<?php

declare(strict_types=1);

namespace App\Libraries;

use App\Models\CartItemModel;
use App\Models\CartModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\StockMovementModel;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;
use RuntimeException;

final class ShoppingService
{
    public const SHIPPING_MINOR = 0;

    private readonly StoreTransaction $transaction;
    private readonly CartModel $carts;
    private readonly CartItemModel $items;

    public function __construct(private readonly BaseConnection $db)
    {
        $this->transaction = new StoreTransaction($db);
        $this->carts = new CartModel($db);
        $this->items = new CartItemModel($db);
    }

    public function summary(int $customerId): array
    {
        $rows = $this->db->table('cart_items')
            ->select('cart_items.id, cart_items.product_id, cart_items.quantity, products.name, products.slug, products.stock, products.is_active, products.image, categories.is_active AS category_active')
            ->select($this->priceSelection('products.price'), false)
            ->join('carts', 'carts.id = cart_items.cart_id')
            ->join('products', 'products.id = cart_items.product_id')
            ->join('categories', 'categories.id = products.category_id')
            ->where('carts.user_id', $customerId)
            ->orderBy('cart_items.product_id')
            ->get()
            ->getResultArray();

        $subtotal = 0;
        $ready = $rows !== [];
        foreach ($rows as &$row) {
            $row['public'] = (int) $row['is_active'] === 1 && (int) $row['category_active'] === 1;
            $row['problem'] = $this->availability($row, $row['public'], (int) $row['quantity']);
            $ready = $ready && $row['problem'] === null;
            $row['unit_minor'] = Rupiah::minor($row['price']);
            $row['line_minor'] = Rupiah::line($row['unit_minor'], (int) $row['quantity']);
            $subtotal = Rupiah::sum($subtotal, $row['line_minor']);
        }
        unset($row);

        return [
            'items'    => $rows,
            'subtotal' => $subtotal,
            'ready'    => $ready,
            'revision' => $this->revision($rows),
        ];
    }

    public function add(int $customerId, int $productId, int $quantity): void
    {
        if ($quantity < 1) {
            throw new DomainException('Jumlah minimal 1.');
        }

        $this->transaction->run(function () use ($customerId, $productId, $quantity): void {
            $this->lockCustomer($customerId);
            $cartId = $this->cartId($customerId);
            $existing = $cartId === null ? null : $this->items->where(['cart_id' => $cartId, 'product_id' => $productId])->first();
            $desired = (int) ($existing['quantity'] ?? 0) + $quantity;
            $product = $this->lockProduct($productId, true);
            $this->requireAvailable($product, $this->lockCategory((int) $product['category_id']), $desired);

            if ($cartId === null) {
                $cartId = (int) $this->carts->insert(['user_id' => $customerId]);
            }

            if ($existing === null) {
                $this->items->insert(['cart_id' => $cartId, 'product_id' => $productId, 'quantity' => $desired]);
            } else {
                $this->items->update($existing['id'], ['quantity' => $desired]);
            }
        });
    }

    public function update(int $customerId, int $itemId, int $quantity): void
    {
        if ($quantity < 1) {
            throw new DomainException('Jumlah minimal 1.');
        }

        $this->transaction->run(function () use ($customerId, $itemId, $quantity): void {
            $this->lockCustomer($customerId);
            $item = $this->ownedItem($customerId, $itemId);
            $product = $this->lockProduct((int) $item['product_id'], true);
            $this->requireAvailable($product, $this->lockCategory((int) $product['category_id']), $quantity);
            $this->items->update($item['id'], ['quantity' => $quantity]);
        });
    }

    public function delete(int $customerId, int $itemId): void
    {
        $this->transaction->run(function () use ($customerId, $itemId): void {
            $this->lockCustomer($customerId);
            $item = $this->ownedItem($customerId, $itemId);
            $this->items->delete($item['id']);
        });
    }

    public function clear(int $customerId): void
    {
        $this->transaction->run(function () use ($customerId): void {
            $this->lockCustomer($customerId);
            $cartId = $this->cartId($customerId);
            if ($cartId !== null) {
                $this->items->where('cart_id', $cartId)->delete();
            }
        });
    }

    public function checkout(int $customerId, string $token, string $revision, array $shipping): string
    {
        $orderNumber = 'PK-' . strtoupper(substr(hash('sha256', $customerId . ':' . $token), 0, 24));

        return $this->transaction->run(function () use ($customerId, $orderNumber, $revision, $shipping): string {
            $this->lockCustomer($customerId);
            $orders = new OrderModel($this->db);
            $previous = $orders->select('order_number')->where(['user_id' => $customerId, 'order_number' => $orderNumber])->first();
            if ($previous !== null) {
                return $previous['order_number'];
            }

            $cartId = $this->cartId($customerId);
            $items = $cartId === null ? [] : $this->items->where('cart_id', $cartId)->orderBy('product_id')->findAll();
            if ($items === []) {
                throw new DomainException('Keranjang belanja masih kosong.');
            }
            if (! hash_equals($this->revision($items), $revision)) {
                throw new DomainException('Isi keranjang berubah. Periksa kembali sebelum checkout.');
            }

            $products = [];
            foreach ($items as $item) {
                $pid = (int) $item['product_id'];
                $products[$pid] = $this->lockProduct($pid);
            }
            $categories = [];
            foreach (array_unique(array_column($products, 'category_id')) as $cid) {
                $categories[(int) $cid] = $this->lockCategory((int) $cid);
            }

            $lines = [];
            $subtotal = 0;
            foreach ($items as $item) {
                $pid = (int) $item['product_id'];
                $product = $products[$pid];
                $qty = (int) $item['quantity'];
                $this->requireAvailable($product, $categories[(int) $product['category_id']], $qty);

                $price = Rupiah::minor($product['price']);
                $line = Rupiah::line($price, $qty);
                $subtotal = Rupiah::sum($subtotal, $line);
                $lines[] = [
                    'product_id'   => $pid,
                    'product_name' => $product['name'],
                    'unit_price'   => Rupiah::decimal($price),
                    'quantity'     => $qty,
                    'subtotal'     => Rupiah::decimal($line),
                ];
            }

            $orderId = $orders->insert([
                'user_id'          => $customerId,
                'order_number'     => $orderNumber,
                'subtotal'         => Rupiah::decimal($subtotal),
                'shipping_cost'    => Rupiah::decimal(self::SHIPPING_MINOR),
                'total_amount'     => Rupiah::decimal(Rupiah::sum($subtotal, self::SHIPPING_MINOR)),
                'status'           => 'pending',
                'shipping_name'    => $shipping['shipping_name'],
                'shipping_phone'   => $shipping['shipping_phone'],
                'shipping_address' => $shipping['shipping_address'],
            ]);
            if ($orderId === false) {
                throw new RuntimeException('Pesanan gagal dibuat.');
            }

            $orderItems = new OrderItemModel($this->db);
            $productModel = new ProductModel($this->db);
            $movements = new StockMovementModel($this->db);
            foreach ($lines as $line) {
                $pid = $line['product_id'];
                $qty = $line['quantity'];
                $orderItems->insert($line + ['order_id' => $orderId]);
                $productModel->update($pid, ['stock' => (int) $products[$pid]['stock'] - $qty]);
                $movements->recordChange($pid, -$qty, 'Checkout pelanggan #' . $orderNumber, (int) $orderId);
            }

            $this->items->where('cart_id', $cartId)->delete();

            return $orderNumber;
        });
    }

    private function cartId(int $customerId): ?int
    {
        $cart = $this->carts->select('id')->where('user_id', $customerId)->first();

        return $cart === null ? null : (int) $cart['id'];
    }

    private function ownedItem(int $customerId, int $itemId): array
    {
        $cartId = $this->cartId($customerId);
        $item = $cartId === null ? null : $this->items->where('cart_id', $cartId)->find($itemId);

        return $item ?? throw PageNotFoundException::forPageNotFound();
    }

    private function lockCustomer(int $customerId): void
    {
        $customer = $this->transaction->lockRow($this->db->table('users')->select('role_id, is_active')->where('id', $customerId));
        if ($customer === null || (int) $customer['is_active'] !== 1) {
            throw new DomainException('Akun pelanggan tidak aktif.');
        }
        $role = $this->transaction->lockRow($this->db->table('roles')->select('name')->where('id', $customer['role_id']), true);
        if (($role['name'] ?? null) !== AccountAuth::CUSTOMER) {
            throw new DomainException('Akun ini tidak dapat berbelanja.');
        }
    }

    private function lockProduct(int $id, bool $shared = false): array
    {
        $product = $this->transaction->lockRow(
            $this->db->table('products')->select('id, category_id, name, stock, is_active')->select($this->priceSelection('price'), false)->where('id', $id),
            $shared,
        );

        return $product ?? throw new DomainException('Produk tidak ditemukan.');
    }

    private function lockCategory(int $id): bool
    {
        $cat = $this->transaction->lockRow($this->db->table('categories')->select('is_active')->where('id', $id), true);

        return (int) ($cat['is_active'] ?? 0) === 1;
    }

    private function requireAvailable(array $product, bool $categoryActive, int $quantity): void
    {
        $problem = $this->availability($product, (int) $product['is_active'] === 1 && $categoryActive, $quantity);
        if ($problem !== null) {
            throw new DomainException($product['name'] . ' · ' . $problem);
        }
    }

    private function availability(array $product, bool $public, int $quantity): ?string
    {
        return match (true) {
            ! $public => 'Produk tidak aktif.',
            (int) $product['stock'] === 0 => 'Stok habis.',
            $quantity < 1 => 'Jumlah minimal 1.',
            $quantity > (int) $product['stock'] => 'Jumlah melebihi stok tersedia.',
            default => null,
        };
    }

    private function priceSelection(string $column): string
    {
        return $this->db->DBDriver === 'MySQLi' ? "CAST($column AS CHAR) AS price" : "CAST($column AS TEXT) AS price";
    }

    private function revision(array $items): string
    {
        $rows = [];
        foreach ($items as $item) {
            $rows[] = [(int) $item['id'], (int) $item['product_id'], (int) $item['quantity']];
        }

        return hash('sha256', json_encode($rows, JSON_THROW_ON_ERROR));
    }
}
