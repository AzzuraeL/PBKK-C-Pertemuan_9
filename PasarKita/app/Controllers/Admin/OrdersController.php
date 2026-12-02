<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class OrdersController extends BaseController
{
    public function index(): string
    {
        $q = trim((string) $this->request->getGet('q'));
        $status = trim((string) $this->request->getGet('status'));

        $model = (new OrderModel())
            ->select('orders.*, users.name AS customer_name, users.email AS customer_email')
            ->join('users', 'users.id = orders.user_id');

        if ($q !== '') {
            $model->groupStart()->like('orders.order_number', $q)->orLike('users.name', $q)->orLike('users.email', $q)->groupEnd();
        }
        if (in_array($status, ['pending', 'processing', 'shipped', 'completed', 'cancelled'], true)) {
            $model->where('orders.status', $status);
        }

        $orders = $model->orderBy('orders.id', 'DESC')->findAll();
        $payments = new PaymentModel();
        foreach ($orders as &$order) {
            $latest = $payments->where('order_id', (int) $order['id'])->orderBy('id', 'DESC')->first();
            $order['payment_method'] = $latest['method'] ?? null;
            $order['payment_status'] = $latest['status'] ?? null;
        }
        unset($order);

        return view('admin/orders/index', [
            'title'       => 'Invoice & Manajemen Pesanan',
            'activeAdmin' => 'orders',
            'orders'      => $orders,
            'search'      => $q,
            'status'      => $status,
        ]);
    }

    public function detail(string $number): string
    {
        OrderModel::requireValidNumber($number);
        $order = (new OrderModel())
            ->select('orders.*, users.name AS customer_name, users.email AS customer_email')
            ->join('users', 'users.id = orders.user_id')
            ->where('orders.order_number', $number)
            ->first() ?? throw PageNotFoundException::forPageNotFound();

        $payment = (new PaymentModel())->where('order_id', (int) $order['id'])->orderBy('id', 'DESC')->first();
        $items = (new OrderItemModel())->where('order_id', (int) $order['id'])->findAll();

        return view('admin/orders/detail', [
            'title'       => 'Detail Invoice ' . $order['order_number'],
            'activeAdmin' => 'orders',
            'order'       => $order + [
                'payment_id'     => $payment['id'] ?? null,
                'payment_method' => $payment['method'] ?? null,
                'payment_status' => $payment['status'] ?? null,
            ],
            'items'       => $items,
            'notice'      => session()->getFlashdata('notice'),
            'error'       => session()->getFlashdata('error'),
        ]);
    }
}
