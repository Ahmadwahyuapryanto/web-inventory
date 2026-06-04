<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Auth Routes
$routes->get('/', 'Auth::index');
$routes->get('/login', 'Auth::index');
$routes->post('/login', 'Auth::login');
$routes->get('/logout', 'Auth::logout');
$routes->get('/ganti-password', 'Auth::gantiPassword', ['filter' => 'auth']);
$routes->post('/ganti-password', 'Auth::updatePassword', ['filter' => 'auth']);

// Dashboard
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);

// Barang
$routes->group('barang', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Barang::index');
    $routes->get('create', 'Barang::create');
    $routes->post('store', 'Barang::store');
    $routes->get('edit/(:num)', 'Barang::edit/$1');
    $routes->post('update/(:num)', 'Barang::update/$1');
    $routes->get('delete/(:num)', 'Barang::delete/$1');
    $routes->get('detail/(:num)', 'Barang::detail/$1');
});

// Supplier
$routes->group('supplier', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Supplier::index');
    $routes->get('create', 'Supplier::create');
    $routes->post('store', 'Supplier::store');
    $routes->get('edit/(:num)', 'Supplier::edit/$1');
    $routes->post('update/(:num)', 'Supplier::update/$1');
    $routes->get('delete/(:num)', 'Supplier::delete/$1');
});

// Kategori
$routes->group('kategori', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Kategori::index');
    $routes->post('store', 'Kategori::store');
    $routes->post('update/(:num)', 'Kategori::update/$1');
    $routes->get('delete/(:num)', 'Kategori::delete/$1');
});

// Barang Masuk
$routes->group('barang-masuk', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'BarangMasuk::index');
    $routes->get('create', 'BarangMasuk::create');
    $routes->post('store', 'BarangMasuk::store');
    $routes->get('cetak/(:num)', 'BarangMasuk::cetak/$1');
    $routes->get('delete/(:num)', 'BarangMasuk::delete/$1');
});

// Barang Keluar
$routes->group('barang-keluar', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'BarangKeluar::index');
    $routes->get('create', 'BarangKeluar::create');
    $routes->post('store', 'BarangKeluar::store');
    $routes->get('cetak/(:num)', 'BarangKeluar::cetak/$1');
    $routes->get('delete/(:num)', 'BarangKeluar::delete/$1');
});

// Retur
$routes->group('retur', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Retur::index');
    $routes->get('create', 'Retur::create');
    $routes->post('store', 'Retur::store');
    $routes->get('edit/(:num)', 'Retur::edit/$1');
    $routes->post('update/(:num)', 'Retur::update/$1');
    $routes->get('delete/(:num)', 'Retur::delete/$1');
    $routes->get('cetak/(:num)', 'Retur::cetak/$1');
});

// Stok
$routes->group('stok', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Stok::index');
    $routes->get('opname', 'Stok::opname');
    $routes->post('opname/save', 'Stok::saveOpname');
});

// Laporan
$routes->group('laporan', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Laporan::index');
    $routes->get('barang', 'Laporan::barang');
    $routes->get('supplier', 'Laporan::supplier');
    $routes->get('barang-masuk', 'Laporan::barangMasuk');
    $routes->get('barang-keluar', 'Laporan::barangKeluar');
    $routes->get('retur', 'Laporan::retur');
    $routes->get('stok', 'Laporan::stok');
    $routes->get('transaksi-periode', 'Laporan::transaksiPeriode');
    $routes->get('export-excel/(:any)', 'Laporan::exportExcel/$1');
});

// Users (Admin Only)
$routes->group('users', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Users::index');
    $routes->get('create', 'Users::create');
    $routes->post('store', 'Users::store');
    $routes->get('edit/(:num)', 'Users::edit/$1');
    $routes->post('update/(:num)', 'Users::update/$1');
    $routes->get('delete/(:num)', 'Users::delete/$1');
});
