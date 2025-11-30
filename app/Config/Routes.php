<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// app/Config/Routes.php

// Rute untuk menampilkan form registrasi (GET)
$routes->get('register', 'AuthController::register'); 


// Rute untuk memproses data registrasi (POST)
$routes->post('register/save', 'AuthController::save');
$routes->get('login', 'AuthController::login');
$routes->post('login/authenticate', 'AuthController::authenticate');
$routes->get('logout', 'AuthController::logout');

$routes->group('admin', function($routes) {
    $routes->get('/', 'AdminController::index');
    $routes->get('bookings', 'AdminController::bookings');
    $routes->get('jadwal', 'AdminController::jadwal');
    $routes->get('layanan', 'AdminController::layanan');
    $routes->get('keranjang', 'AdminController::keranjang');
    $routes->get('notifikasi', 'AdminController::notifikasi');
    $routes->get('laporan', 'AdminController::laporan');
    $routes->get('users', 'AdminController::users');

    $routes->post('bookings/store', 'AdminController::bookingsStore');
    $routes->post('bookings/update/(:num)', 'AdminController::bookingsUpdate/$1');
    $routes->post('bookings/delete/(:num)', 'AdminController::bookingsDelete/$1');

    $routes->post('jadwal/store', 'AdminController::jadwalStore');
    $routes->post('jadwal/update/(:num)', 'AdminController::jadwalUpdate/$1');
    $routes->post('jadwal/delete/(:num)', 'AdminController::jadwalDelete/$1');

    $routes->post('layanan/store', 'AdminController::layananStore');
    $routes->post('layanan/update/(:num)', 'AdminController::layananUpdate/$1');
    $routes->post('layanan/delete/(:num)', 'AdminController::layananDelete/$1');

    $routes->post('notifikasi/store', 'AdminController::notifikasiStore');
    $routes->post('notifikasi/update/(:num)', 'AdminController::notifikasiUpdate/$1');
    $routes->post('notifikasi/delete/(:num)', 'AdminController::notifikasiDelete/$1');

    $routes->post('laporan/store', 'AdminController::laporanStore');
    $routes->post('laporan/update/(:num)', 'AdminController::laporanUpdate/$1');
    $routes->post('laporan/delete/(:num)', 'AdminController::laporanDelete/$1');

    $routes->post('users/store', 'AdminController::usersStore');
    $routes->post('users/update/(:num)', 'AdminController::usersUpdate/$1');
    $routes->post('users/delete/(:num)', 'AdminController::usersDelete/$1');
});

$routes->group('api', ['namespace' => 'App\\Controllers\\Api'], function($routes) {
    // --- Auth ---
    $routes->post('register', 'AuthApi::register');
    $routes->post('login', 'AuthApi::login');
    $routes->options('login', 'AuthApi::login');
    $routes->options('register', 'AuthApi::register');

    $routes->post('auth/register', 'AuthApi::register');
    $routes->post('auth/login', 'AuthApi::login');
    $routes->post('auth/logout', 'AuthApi::logout');
    $routes->options('auth/login', 'AuthApi::login');
    $routes->options('auth/register', 'AuthApi::register');

    // --- Users ---
    $routes->get('profile', 'UserApi::profile');
    $routes->put('profile', 'UserApi::updateProfile');
    $routes->options('profile', 'UserApi::updateProfile');
    $routes->get('users', 'UserApi::index');
    $routes->get('users/(:num)', 'UserApi::show/$1');

    // --- Layanan / Services ---
    // List layanan (dipakai Flutter: GET /api/services)
    $routes->get('services', 'LayananApi::index');
    $routes->options('services', 'LayananApi::index');

    // Alias /layanan
    $routes->get('layanan', 'LayananApi::index');
    $routes->post('layanan', 'LayananApi::create');
    $routes->options('layanan', 'LayananApi::index');

    // Detail layanan
    $routes->get('services/(:num)', 'LayananApi::show/$1');
    $routes->options('services/(:num)', 'LayananApi::show/$1');

    // Reviews layanan
    $routes->get('services/(:num)/reviews', 'LayananApi::reviews/$1');
    $routes->options('services/(:num)/reviews', 'LayananApi::reviews/$1');

    // --- Jadwal ---
    $routes->get('jadwal/available', 'JadwalApi::available');
    $routes->get('jadwal/slots', 'JadwalApi::slots');

    // --- Booking ---
    $routes->get('bookings', 'BookingApi::index');
    $routes->get('bookings/user/(:num)', 'BookingApi::user/$1');
    $routes->post('bookings', 'BookingApi::create');
    $routes->options('bookings', 'BookingApi::create'); // Preflight untuk create booking

    // --- Keranjang ---
    $routes->get('cart', 'KeranjangApi::index');
    $routes->post('cart', 'KeranjangApi::create');
    $routes->options('cart', 'KeranjangApi::create');
    $routes->get('cart/user/(:num)', 'KeranjangApi::user/$1');
    $routes->options('cart/user/(:num)', 'KeranjangApi::user/$1'); 
    $routes->get('cart/summary', 'KeranjangApi::summary');
    $routes->options('cart/summary', 'KeranjangApi::summary');
    $routes->get('cart/user/(:num)/summary', 'KeranjangApi::summary/$1');
    $routes->options('cart/user/(:num)/summary', 'KeranjangApi::summary/$1');
    $routes->get('keranjang', 'KeranjangApi::index');
    $routes->post('keranjang', 'KeranjangApi::create');
    $routes->options('keranjang', 'KeranjangApi::create');
    $routes->get('keranjang/summary', 'KeranjangApi::summary');
    $routes->options('keranjang/summary', 'KeranjangApi::summary');
    $routes->get('keranjang/user/(:num)/summary', 'KeranjangApi::summary/$1');
    $routes->options('keranjang/user/(:num)/summary', 'KeranjangApi::summary/$1');

    // --- Notifikasi & Laporan ---
    $routes->get('notifikasi/user/(:num)', 'NotifikasiApi::user/$1');
    $routes->get('laporan', 'LaporanApi::index');
});
