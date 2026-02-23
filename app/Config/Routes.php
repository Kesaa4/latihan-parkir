<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::login');

// Auth Routes
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/processLogin', 'Auth::processLogin');
$routes->get('auth/logout', 'Auth::logout');

// Dashboard (All roles)
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

// Parkir Routes (Petugas & Admin)
$routes->group('parkir', ['filter' => 'auth:admin,petugas'], function($routes) {
    $routes->get('/', 'Parkir::index');
    $routes->get('masuk', 'Parkir::masuk');
    $routes->post('simpanMasuk', 'Parkir::simpanMasuk');
    $routes->get('keluar/(:num)', 'Parkir::keluar/$1');
    $routes->get('riwayat', 'Parkir::riwayat');
    $routes->get('struk/(:num)', 'Parkir::cetakStruk/$1');
    $routes->get('cetak/(:num)', 'Parkir::cetakStruk/$1');
});

// Admin Routes
$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {
    // Users
    $routes->get('users', 'Admin\Users::index');
    $routes->get('users/create', 'Admin\Users::create');
    $routes->post('users/store', 'Admin\Users::store');
    $routes->get('users/edit/(:num)', 'Admin\Users::edit/$1');
    $routes->post('users/update/(:num)', 'Admin\Users::update/$1');
    $routes->get('users/delete/(:num)', 'Admin\Users::delete/$1');
    
    // Tarif
    $routes->get('tarif', 'Admin\Tarif::index');
    $routes->post('tarif/update/(:num)', 'Admin\Tarif::update/$1');
    
    // Area Parkir
    $routes->get('area', 'Admin\AreaParkir::index');
    $routes->get('area/create', 'Admin\AreaParkir::create');
    $routes->post('area/store', 'Admin\AreaParkir::store');
    $routes->get('area/edit/(:num)', 'Admin\AreaParkir::edit/$1');
    $routes->post('area/update/(:num)', 'Admin\AreaParkir::update/$1');
    $routes->get('area/delete/(:num)', 'Admin\AreaParkir::delete/$1');
    
    // Log Aktivitas
    $routes->get('log', 'Admin\LogAktivitas::index');
});

// Owner Routes
$routes->group('owner', ['filter' => 'auth:owner'], function($routes) {
    $routes->get('laporan', 'Owner\Laporan::index');
});
