<?php

namespace App\Controllers;

use App\Libraries\OrderLifecycle;
use DomainException;

class OrderActionsController extends BaseController
{
    public function submit(string $number)
    {
        $user = service('account')->current();
        $method = trim((string) $this->request->getPost('method'));
        $previous = (int) $this->request->getPost('previous_payment_id');

        try {
            (new OrderLifecycle(db_connect()))->submit($number, (int) $user['id'], $method, $previous);
        } catch (DomainException $e) {
            return redirect()->route('orders.detail', [$number], 303)->with('error', $e->getMessage());
        }

        return redirect()->route('orders.detail', [$number], 303)->with('notice', 'Pengajuan pembayaran simulasi berhasil dicatat.');
    }

    public function cancel(string $number)
    {
        $user = service('account')->current();
        try {
            (new OrderLifecycle(db_connect()))->cancel($number, (int) $user['id']);
        } catch (DomainException $e) {
            return redirect()->route('orders.detail', [$number], 303)->with('error', $e->getMessage());
        }

        return redirect()->route('orders.detail', [$number], 303)->with('notice', 'Pesanan dibatalkan dan stok dikembalikan.');
    }

    public function review(string $number, string $decision)
    {
        $paymentId = (int) $this->request->getPost('payment_id');
        try {
            (new OrderLifecycle(db_connect()))->review($number, $paymentId, $decision === 'approve');
        } catch (DomainException $e) {
            return redirect()->route('admin.orders.detail', [$number], 303)->with('error', $e->getMessage());
        }

        return redirect()->route('admin.orders.detail', [$number], 303)
            ->with('notice', $decision === 'approve' ? 'Pembayaran disetujui dan pesanan diproses.' : 'Pengajuan pembayaran ditolak.');
    }

    public function advance(string $number, string $target)
    {
        try {
            (new OrderLifecycle(db_connect()))->advance($number, $target);
        } catch (DomainException $e) {
            return redirect()->route('admin.orders.detail', [$number], 303)->with('error', $e->getMessage());
        }

        return redirect()->route('admin.orders.detail', [$number], 303)->with('notice', 'Status pemenuhan pesanan diperbarui.');
    }

    public function adminCancel(string $number)
    {
        try {
            (new OrderLifecycle(db_connect()))->cancel($number, null);
        } catch (DomainException $e) {
            return redirect()->route('admin.orders.detail', [$number], 303)->with('error', $e->getMessage());
        }

        return redirect()->route('admin.orders.detail', [$number], 303)->with('notice', 'Pesanan dibatalkan oleh Admin dan stok dikembalikan.');
    }
}
