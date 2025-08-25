<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('cekdb', 'Cekdb::index');

$routes->get('/register', 'Auth::register');
$routes->post('/save-register', 'Auth::saveRegister');
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::doLogin');
$routes->get('/logout', 'Auth::logout');

$routes->get('/dashboard', 'Admin::dashboard');
$routes->get('/kelola_user', 'Admin::kelola_user');
$routes->get('/kelola_kategori', 'Admin::kelola_kategori');
$routes->get('/kelola_event', 'Admin::kelola_event');
$routes->get('/kelola_pemesanan', 'Admin::kelola_pemesanan');

$routes->get('/hapus_user/(:num)', 'Admin::hapus_user/$1');

$routes->get('/hapus_kategori/(:num)', 'Admin::hapus_kategori/$1');
$routes->post('/update_kategori/(:num)', 'Admin::update_kategori/$1');
$routes->post('/simpan_kategori', 'Admin::simpan_kategori');

$routes->get('/hapus_event/(:num)', 'Admin::hapus_event/$1');
$routes->post('/update_event/(:num)', 'Admin::update_event/$1');
$routes->post('/simpan_event', 'Admin::simpan_event');

$routes->get('/hapus_pemesanan/(:num)', 'Admin::hapus_pemesanan/$1');
$routes->post('/ubah_status_pembayaran/(:num)', 'Admin::ubah_status_pembayaran/$1');
$routes->post('/simpan_pemesanan', 'User::simpan_pemesanan');

$routes->get('/beranda', 'User::beranda');
$routes->get('/event', 'User::event');
$routes->get('event/detail/(:num)', 'User::detail_event/$1');
$routes->get('/riwayat', 'User::riwayat', ['filter' => 'auth']);
$routes->get('user/tiket_pdf/(:num)', 'User::download/$1');

$routes->get('/profil', 'User::profil');
$routes->post('/updateProfil', 'User::updateProfil');
