<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Home redirect to login
$routes->get('/', 'AuthController::login');

// Auth
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::attemptLogin');
$routes->get('/logout', 'AuthController::logout');

// Customer (Public - accessed via QR code)
$routes->get('/menu/(:alphanum)', 'MenuController::index/$1');
$routes->post('/menu/(:alphanum)/order', 'MenuController::order/$1');
$routes->get('/order/success/(:any)', 'MenuController::orderSuccess/$1');

// Admin (protected by AuthFilter)
$routes->group('admin', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Admin\DashboardController::index');

    // Categories
    $routes->get('categories', 'Admin\CategoryController::index');
    $routes->get('categories/create', 'Admin\CategoryController::create');
    $routes->post('categories/store', 'Admin\CategoryController::store');
    $routes->get('categories/edit/(:num)', 'Admin\CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'Admin\CategoryController::update/$1');
    $routes->get('categories/delete/(:num)', 'Admin\CategoryController::delete/$1');

    // POS Cashier
    $routes->get('pos', 'Admin\PosController::index');
    $routes->post('pos/process', 'Admin\PosController::processOrder');

    // Products
    $routes->get('products', 'Admin\ProductController::index');
    $routes->get('products/create', 'Admin\ProductController::create');
    $routes->post('products/store', 'Admin\ProductController::store');
    $routes->get('products/edit/(:num)', 'Admin\ProductController::edit/$1');
    $routes->post('products/update/(:num)', 'Admin\ProductController::update/$1');
    $routes->get('products/delete/(:num)', 'Admin\ProductController::delete/$1');

    // Tables
    $routes->get('tables', 'Admin\TableController::index');
    $routes->get('tables/create', 'Admin\TableController::create');
    $routes->post('tables/store', 'Admin\TableController::store');
    $routes->get('tables/edit/(:num)', 'Admin\TableController::edit/$1');
    $routes->post('tables/update/(:num)', 'Admin\TableController::update/$1');
    $routes->get('tables/delete/(:num)', 'Admin\TableController::delete/$1');
    $routes->get('tables/qrcode/(:num)', 'Admin\TableController::generateQR/$1');
    $routes->get('tables/regenerate-token/(:num)', 'Admin\TableController::regenerateToken/$1');

    // Orders
    $routes->get('orders', 'Admin\OrderController::index');
    $routes->get('orders/history', 'Admin\OrderController::history');
    $routes->get('orders/detail/(:num)', 'Admin\OrderController::detail/$1');
    $routes->post('orders/update-status/(:num)', 'Admin\OrderController::updateStatus/$1');

    // Notification API
    $routes->get('notifications/check', 'Admin\OrderController::checkNotifications');
});
