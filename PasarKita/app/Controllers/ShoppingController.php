<?php

namespace App\Controllers;

use App\Libraries\ShoppingService;
use DomainException;

class ShoppingController extends BaseController
{
    public function cart(): string
    {
        $user = service('account')->current();
        $summary = (new ShoppingService(db_connect()))->summary((int) $user['id']);

        return view('shopping/cart', [
            'title'   => 'Keranjang Belanja',
            'summary' => $summary,
            'notice'  => session()->getFlashdata('notice'),
            'error'   => session()->getFlashdata('error'),
        ]);
    }

    public function add()
    {
        $user = service('account')->current();
        $productId = (int) $this->request->getPost('product_id');
        $qty = (int) $this->request->getPost('quantity');

        try {
            (new ShoppingService(db_connect()))->add((int) $user['id'], $productId, $qty);
        } catch (DomainException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->route('cart', [], 303)->with('notice', 'Produk ditambahkan ke keranjang.');
    }

    public function update(int $itemId)
    {
        $user = service('account')->current();
        $qty = (int) $this->request->getPost('quantity');

        try {
            (new ShoppingService(db_connect()))->update((int) $user['id'], $itemId, $qty);
        } catch (DomainException $e) {
            return redirect()->route('cart', [], 303)->with('error', $e->getMessage());
        }

        return redirect()->route('cart', [], 303)->with('notice', 'Jumlah produk di keranjang diperbarui.');
    }

    public function delete(int $itemId)
    {
        $user = service('account')->current();
        (new ShoppingService(db_connect()))->delete((int) $user['id'], $itemId);

        return redirect()->route('cart', [], 303)->with('notice', 'Produk dihapus dari keranjang.');
    }

    public function clear()
    {
        $user = service('account')->current();
        (new ShoppingService(db_connect()))->clear((int) $user['id']);

        return redirect()->route('cart', [], 303)->with('notice', 'Keranjang belanja dikosongkan.');
    }

    public function checkoutForm()
    {
        $user = service('account')->current();
        $summary = (new ShoppingService(db_connect()))->summary((int) $user['id']);
        if (! $summary['ready']) {
            return redirect()->route('cart', [], 303)->with('error', 'Periksa isi keranjang Anda sebelum checkout.');
        }

        return view('shopping/checkout', [
            'title'         => 'Checkout & Pengiriman',
            'user'          => $user,
            'summary'       => $summary,
            'checkoutToken' => bin2hex(random_bytes(12)),
            'error'         => session()->getFlashdata('error'),
        ]);
    }

    public function checkout()
    {
        $user = service('account')->current();
        $shipping = [
            'shipping_name'    => trim((string) $this->request->getPost('shipping_name')),
            'shipping_phone'   => trim((string) $this->request->getPost('shipping_phone')),
            'shipping_address' => trim((string) $this->request->getPost('shipping_address')),
        ];
        if (! $this->validateData($shipping, [
            'shipping_name'    => 'required|max_length[120]',
            'shipping_phone'   => 'required|max_length[30]',
            'shipping_address' => 'required|max_length[1000]',
        ])) {
            return redirect()->route('checkout', [], 303)->with('error', 'Lengkapi nama penerima, telepon, dan alamat pengiriman.');
        }

        $token = trim((string) $this->request->getPost('checkout_token'));
        $revision = trim((string) $this->request->getPost('cart_revision'));

        try {
            $orderNumber = (new ShoppingService(db_connect()))->checkout((int) $user['id'], $token, $revision, $shipping);
        } catch (DomainException $e) {
            return redirect()->route('cart', [], 303)->with('error', $e->getMessage());
        }

        return redirect()->route('orders.detail', [$orderNumber], 303)->with('notice', 'Pesanan berhasil dibuat. Pilih metode pembayaran simulasi.');
    }
}
