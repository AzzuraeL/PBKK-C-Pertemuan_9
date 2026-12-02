<?php

declare(strict_types=1);

namespace App\Libraries;

use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\ProductModel;
use App\Models\StockMovementModel;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;

final class OrderLifecycle
{
    public const ORDER_LABELS = [
        'pending'    => 'Menunggu pembayaran',
        'processing' => 'Diproses',
        'shipped'    => 'Dikirim',
        'completed'  => 'Selesai',
        'cancelled'  => 'Dibatalkan',
    ];

    public const METHODS = [
        'bank_transfer' => 'Transfer bank (simulasi)',
        'cod'           => 'Bayar di tempat / COD (simulasi)',
    ];

    public const DISCLOSURE = 'Pembayaran ini hanya simulasi untuk keperluan pembelajaran. Tidak ada transaksi uang sungguhan.';

    private readonly StoreTransaction $transaction;
    private readonly PaymentModel $payments;

    public function __construct(private readonly BaseConnection $db)
    {
        $this->transaction = new StoreTransaction($db);
        $this->payments = new PaymentModel($db);
    }

    public static function paymentLabel(array $order): string
    {
        return match ($order['payment_status'] ?? null) {
            'pending' => ($order['payment_method'] ?? '') === 'cod' ? 'Menunggu penyelesaian COD' : 'Menunggu Verifikasi',
            'paid'    => 'Dibayar',
            'failed'  => $order['status'] === 'cancelled' ? 'Pembayaran dibatalkan' : 'Pembayaran ditolak',
            default   => 'Belum diajukan',
        };
    }

    public static function canSubmit(array $order): bool
    {
        return $order['status'] === 'pending' && in_array($order['payment_status'] ?? null, [null, 'failed'], true);
    }

    public static function canReview(array $order): bool
    {
        return $order['status'] === 'pending' && ($order['payment_status'] ?? null) === 'pending' && ($order['payment_method'] ?? null) === 'bank_transfer';
    }

    public static function canCancel(array $order): bool
    {
        return ($order['status'] === 'pending' && ($order['payment_status'] ?? null) !== 'paid')
            || ($order['status'] === 'processing' && ($order['payment_method'] ?? null) === 'cod' && ($order['payment_status'] ?? null) === 'pending');
    }

    public static function canFulfill(array $order): bool
    {
        return isset(self::METHODS[$order['payment_method'] ?? ''])
            && (($order['payment_status'] ?? null) === 'paid' || (($order['payment_method'] ?? null) === 'cod' && ($order['payment_status'] ?? null) === 'pending'));
    }

    public function submit(string $number, int $customerId, string $method, int $previousAttempt): void
    {
        if (! isset(self::METHODS[$method])) {
            throw new DomainException('Metode pembayaran simulasi tidak valid.');
        }

        $this->change($number, $customerId, function (array $order) use ($method, $previousAttempt): void {
            $latestId = (int) ($order['payment_id'] ?? 0);
            if ($previousAttempt !== $latestId) {
                if ($order['payment_method'] === $method && in_array($order['payment_status'], ['pending', 'paid'], true)) {
                    return;
                }
                throw new DomainException('Status pengajuan pembayaran telah berubah.');
            }
            if (! self::canSubmit($order)) {
                throw new DomainException('Pesanan tidak dapat menerima pengajuan pembayaran baru.');
            }

            $this->payments->insert([
                'order_id' => $order['id'],
                'method'   => $method,
                'amount'   => Rupiah::decimal(Rupiah::minor((string) $order['total_amount'])),
                'status'   => 'pending',
            ]);
            if ($method === 'cod') {
                (new OrderModel($this->db))->update((int) $order['id'], ['status' => 'processing']);
            }
        });
    }

    public function review(string $number, int $paymentId, bool $approve): void
    {
        $this->change($number, null, function (array $order) use ($paymentId, $approve): void {
            if ($order['payment_method'] !== 'bank_transfer' || (int) $order['payment_id'] !== $paymentId) {
                throw new DomainException('Pengajuan transfer bank tidak sesuai.');
            }
            if (! self::canReview($order)) {
                throw new DomainException('Pembayaran tidak berada pada status menunggu verifikasi.');
            }
            $status = $approve ? 'paid' : 'failed';
            $this->payments->update($paymentId, ['status' => $status, 'paid_at' => $approve ? date('Y-m-d H:i:s') : null]);
            if ($approve) {
                (new OrderModel($this->db))->update((int) $order['id'], ['status' => 'processing']);
            }
        });
    }

    public function advance(string $number, string $target): void
    {
        $expectedPrev = match ($target) {
            'shipped'   => 'processing',
            'completed' => 'shipped',
            default     => throw new DomainException('Transisi status tidak valid.'),
        };

        $this->change($number, null, function (array $order) use ($expectedPrev, $target): void {
            if ($order['status'] === $target) {
                return;
            }
            if ($order['status'] !== $expectedPrev || ! self::canFulfill($order)) {
                throw new DomainException('Pesanan belum siap dipindahkan ke status tersebut.');
            }
            if ($target === 'completed' && $order['payment_method'] === 'cod' && $order['payment_status'] === 'pending') {
                $this->payments->update((int) $order['payment_id'], ['status' => 'paid', 'paid_at' => date('Y-m-d H:i:s')]);
            }
            (new OrderModel($this->db))->update((int) $order['id'], ['status' => $target]);
        });
    }

    public function cancel(string $number, ?int $customerId): void
    {
        $this->change($number, $customerId, function (array $order): void {
            if ($order['status'] === 'cancelled') {
                return;
            }
            if (! self::canCancel($order)) {
                throw new DomainException('Pesanan ini sudah tidak dapat dibatalkan.');
            }

            $items = $this->db->table('order_items')->where('order_id', (int) $order['id'])->get()->getResultArray();
            $products = new ProductModel($this->db);
            $ledger = new StockMovementModel($this->db);
            foreach ($items as $item) {
                $pid = (int) $item['product_id'];
                $qty = (int) $item['quantity'];
                $product = $this->transaction->lockRow($this->db->table('products')->select('stock')->where('id', $pid));
                $products->update($pid, ['stock' => (int) $product['stock'] + $qty]);
                $ledger->recordChange($pid, $qty, 'Pengembalian stok pembatalan pesanan #' . $order['order_number'], (int) $order['id']);
            }
            if (($order['payment_status'] ?? null) === 'pending') {
                $this->payments->update((int) $order['payment_id'], ['status' => 'failed']);
            }
            (new OrderModel($this->db))->update((int) $order['id'], ['status' => 'cancelled']);
        });
    }

    private function change(string $number, ?int $customerId, callable $apply): void
    {
        OrderModel::requireValidNumber($number);

        $this->transaction->run(function () use ($number, $customerId, $apply): void {
            $query = $this->db->table('orders')->where('order_number', $number);
            if ($customerId !== null) {
                $query->where('user_id', $customerId);
            }
            $order = $this->transaction->lockRow($query) ?? throw PageNotFoundException::forPageNotFound();
            $payment = $this->payments->where('order_id', $order['id'])->orderBy('id', 'DESC')->first();
            $apply($order + [
                'payment_id'     => $payment['id'] ?? null,
                'payment_method' => $payment['method'] ?? null,
                'payment_status' => $payment['status'] ?? null,
                'payment_amount' => $payment['amount'] ?? null,
            ]);
        });
    }
}
