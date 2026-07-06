<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ---------- Auth (Soal 03: validasi login dari database) ----------
$routes->get('/', 'Auth::login');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');

// ---------- Menu Burjo (Soal 02: Model + Migration/Seeder) --------
$routes->group('menu', ['filter' => 'authFilter'], function ($routes) {
    $routes->get('/', 'Menu::index');
    $routes->get('create', 'Menu::create');
    $routes->post('store', 'Menu::store');
    $routes->get('edit/(:num)', 'Menu::edit/$1');
    $routes->post('update/(:num)', 'Menu::update/$1');
    $routes->get('delete/(:num)', 'Menu::delete/$1');
});

// ---------- Laporan PDF (Soal 04: Dompdf) --------------------------
$routes->get('laporan/pdf', 'Laporan::pdfMenu', ['filter' => 'authFilter']);

// ---------- Keranjang Belanja (Soal 05: Cart library) --------------
$routes->group('cart', ['filter' => 'authFilter'], function ($routes) {
    $routes->get('/', 'CartController::index');
    $routes->post('add/(:num)', 'CartController::add/$1');
    $routes->post('update/(:any)', 'CartController::update/$1');
    $routes->get('remove/(:any)', 'CartController::remove/$1');
    $routes->get('destroy', 'CartController::destroy');
});
