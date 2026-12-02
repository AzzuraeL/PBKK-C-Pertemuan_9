<?php

namespace App\Controllers;

use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class OrdersController extends BaseController
{
    public function index(): string
    {
        $user = service('account')->current();
        $orders = (new OrderModel())->where('user_id', (int) $user['id'])->orderBy('id', 'DESC')->findAll();
        $payments = new PaymentModel();
        foreach ($orders as &$order) {
            $latest = $payments->where('order_id', (int) $order['id'])->orderBy('id', 'DESC')->first();
            $order['payment_method'] = $latest['method'] ?? null;
            $order['payment_status'] = $latest['status'] ?? null;
        }
        unset($order);

        return view('shopping/orders', [
            'title'  => 'Riwayat Pesanan & Invoice',
            'orders' => $orders,
        ]);
    }

    public function detail(string $number): string
    {
        OrderModel::requireValidNumber($number);
        $user = service('account')->current();
        $order = (new OrderModel())->where(['order_number' => $number, 'user_id' => (int) $user['id']])->first()
            ?? throw PageNotFoundException::forPageNotFound();

        $payment = (new PaymentModel())->where('order_id', (int) $order['id'])->orderBy('id', 'DESC')->first();
        $items = (new OrderItemModel())->where('order_id', (int) $order['id'])->findAll();

        return view('shopping/order', [
            'title'  => 'Invoice ' . $order['order_number'],
            'order'  => $order + [
                'payment_id'     => $payment['id'] ?? null,
                'payment_method' => $payment['method'] ?? null,
                'payment_status' => $payment['status'] ?? null,
            ],
            'items'  => $items,
            'notice' => session()->getFlashdata('notice'),
            'error'  => session()->getFlashdata('error'),
        ]);
    }
}
