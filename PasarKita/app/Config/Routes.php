<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setAutoRoute(false);

// Publik & Katalog (#21, #30, #31)
$routes->get('/', 'Home::index', ['as' => 'home']);
$routes->get('products', 'Home::catalog', ['as' => 'products']);
$routes->get('products/(:segment)/image', 'Home::image/$1', ['as' => 'products.image']);
$routes->get('products/(:segment)', 'Home::product/$1', ['as' => 'products.detail']);

// Autentikasi (#33, #34, #35)
$routes->get('login', 'AuthController::loginForm', ['as' => 'login', 'filter' => 'account:guest']);
$routes->post('login', 'AuthController::login', ['as' => 'login.submit', 'filter' => 'account:guest']);
$routes->get('register', 'AuthController::registerForm', ['as' => 'register', 'filter' => 'account:guest']);
$routes->post('register', 'AuthController::register', ['as' => 'register.submit', 'filter' => 'account:guest']);
$routes->post('logout', 'AuthController::logout', ['as' => 'logout', 'filter' => 'account:authenticated']);

// Pelanggan: Keranjang, Checkout & Invoice (#25-#29)
$routes->get('customer/dashboard', 'DashboardController::customer', ['as' => 'customer.dashboard', 'filter' => 'account:customer']);
$routes->group('', ['filter' => 'account:customer'], static function (RouteCollection $routes): void {
    $routes->get('cart', 'ShoppingController::cart', ['as' => 'cart']);
    $routes->post('cart/items', 'ShoppingController::add', ['as' => 'cart.items.add']);
    $routes->post('cart/items/(:num)/update', 'ShoppingController::update/$1', ['as' => 'cart.items.update']);
    $routes->post('cart/items/(:num)/delete', 'ShoppingController::delete/$1', ['as' => 'cart.items.delete']);
    $routes->post('cart/clear', 'ShoppingController::clear', ['as' => 'cart.clear']);
    $routes->get('checkout', 'ShoppingController::checkoutForm', ['as' => 'checkout']);
    $routes->post('checkout', 'ShoppingController::checkout', ['as' => 'checkout.submit']);
    $routes->get('orders', 'OrdersController::index', ['as' => 'orders']);
    $routes->get('orders/(:segment)', 'OrdersController::detail/$1', ['as' => 'orders.detail']);
    $routes->post('orders/(:segment)/payment', 'OrderActionsController::submit/$1', ['as' => 'orders.payment']);
    $routes->post('orders/(:segment)/cancel', 'OrderActionsController::cancel/$1', ['as' => 'orders.cancel']);
});

// Admin (#22-#24, #28-#29, #31-#32, Analitik)
$routes->group('admin', ['filter' => 'account:admin'], static function (RouteCollection $routes): void {
    $routes->get('dashboard', 'DashboardController::admin', ['as' => 'admin.dashboard']);

    $routes->get('products', 'Admin\ProductController::index', ['as' => 'admin.products']);
    $routes->get('products/create', 'Admin\ProductController::create', ['as' => 'admin.products.create']);
    $routes->post('products', 'Admin\ProductController::store', ['as' => 'admin.products.store']);
    $routes->get('products/(:num)/edit', 'Admin\ProductController::edit/$1', ['as' => 'admin.products.edit']);
    $routes->post('products/(:num)/update', 'Admin\ProductController::update/$1', ['as' => 'admin.products.update']);
    $routes->post('products/(:num)/delete', 'Admin\ProductController::delete/$1', ['as' => 'admin.products.delete']);

    $routes->get('categories', 'Admin\CategoryController::index', ['as' => 'admin.categories']);
    $routes->get('categories/create', 'Admin\CategoryController::create', ['as' => 'admin.categories.create']);
    $routes->post('categories', 'Admin\CategoryController::store', ['as' => 'admin.categories.store']);
    $routes->get('categories/(:num)/edit', 'Admin\CategoryController::edit/$1', ['as' => 'admin.categories.edit']);
    $routes->post('categories/(:num)/update', 'Admin\CategoryController::update/$1', ['as' => 'admin.categories.update']);
    $routes->post('categories/(:num)/delete', 'Admin\CategoryController::delete/$1', ['as' => 'admin.categories.delete']);

    $routes->get('orders', 'Admin\OrdersController::index', ['as' => 'admin.orders']);
    $routes->get('orders/(:segment)', 'Admin\OrdersController::detail/$1', ['as' => 'admin.orders.detail']);
    $routes->post('orders/(:segment)/payment/approve', 'OrderActionsController::review/$1/approve', ['as' => 'admin.orders.approve']);
    $routes->post('orders/(:segment)/payment/reject', 'OrderActionsController::review/$1/reject', ['as' => 'admin.orders.reject']);
    $routes->post('orders/(:segment)/ship', 'OrderActionsController::advance/$1/shipped', ['as' => 'admin.orders.ship']);
    $routes->post('orders/(:segment)/complete', 'OrderActionsController::advance/$1/completed', ['as' => 'admin.orders.complete']);
    $routes->post('orders/(:segment)/cancel', 'OrderActionsController::adminCancel/$1', ['as' => 'admin.orders.cancel']);

    $routes->get('inventory', 'Admin\InventoryController::index', ['as' => 'admin.inventory']);
    $routes->get('inventory/history', 'Admin\InventoryController::history', ['as' => 'admin.inventory.history']);
    $routes->get('inventory/(:num)/adjust', 'Admin\InventoryController::adjust/$1', ['as' => 'admin.inventory.adjust']);
    $routes->post('inventory/(:num)/adjust', 'Admin\InventoryController::submit/$1', ['as' => 'admin.inventory.submit']);

    $routes->get('analytics', 'Admin\AnalyticsController::index', ['as' => 'admin.analytics']);
});
