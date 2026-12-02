<?php

namespace App\Controllers;

use App\Libraries\ShoppingService;
use App\Models\CategoryModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function customer(): string
    {
        $user = service('account')->current();
        $cart = (new ShoppingService(db_connect()))->summary((int) $user['id']);
        $orders = (new OrderModel())->where('user_id', (int) $user['id'])->orderBy('id', 'DESC')->findAll(5);

        return view('dashboard/customer', [
            'title'     => 'Akun Saya',
            'user'      => $user,
            'cartCount' => array_sum(array_map('intval', array_column($cart['items'], 'quantity'))),
            'orders'    => $orders,
        ]);
    }

    public function admin(): string
    {
        $products = new ProductModel();
        $lowStock = (new ProductModel())->where('stock <=', 5)->where('is_active', 1)->countAllResults();

        return view('dashboard/admin', [
            'title'          => 'Dashboard Admin',
            'activeAdmin'    => 'dashboard',
            'productCount'   => $products->countAllResults(),
            'categoryCount'  => (new CategoryModel())->countAllResults(),
            'customerCount'  => (new UserModel())->join('roles', 'roles.id = users.role_id')->where('roles.name', 'customer')->countAllResults(),
            'pendingOrders'  => (new OrderModel())->where('status', 'pending')->countAllResults(),
            'lowStockCount'  => $lowStock,
            'recentOrders'   => (new OrderModel())->orderBy('id', 'DESC')->findAll(5),
        ]);
    }
}
