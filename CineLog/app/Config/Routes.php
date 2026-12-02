<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setAutoRoute(false);
$routes->get('/', 'Catalog::home', ['as' => 'home']);
$routes->get('films', 'Catalog::index', ['as' => 'films']);
$routes->get('films/(:num)', 'Catalog::detail/$1', ['as' => 'film']);
$routes->get('films/(:num)/poster', 'Catalog::poster/$1', ['as' => 'poster']);
$routes->get('login', 'Auth::form', ['as' => 'login']);
$routes->post('login', 'Auth::login');
$routes->post('logout', 'Auth::logout', ['filter' => 'account:signed-in', 'as' => 'logout']);
$routes->get('account', 'Auth::account', ['filter' => 'account:user', 'as' => 'account']);
$routes->group('admin', ['filter' => 'account:admin'], static function (RouteCollection $routes): void {
    $routes->get('dashboard', 'AdminFilms::dashboard', ['as' => 'admin.dashboard']);
    $routes->get('films', 'AdminFilms::index', ['as' => 'admin.films']);
    $routes->get('films/create', 'AdminFilms::create', ['as' => 'admin.create']);
    $routes->post('films', 'AdminFilms::store', ['as' => 'admin.store']);
    $routes->get('films/(:num)/edit', 'AdminFilms::edit/$1', ['as' => 'admin.edit']);
    $routes->post('films/(:num)/update', 'AdminFilms::update/$1', ['as' => 'admin.update']);
    $routes->post('films/(:num)/delete', 'AdminFilms::delete/$1', ['as' => 'admin.delete']);
});
