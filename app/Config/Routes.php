<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes = Services::routes();

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Auth');
$routes->setDefaultMethod('login');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

// Route untuk Home
$routes->get('/', 'Home::index');
$routes->post('home/store', 'Home::store');

// Route untuk Auth
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/login', 'Auth::processLogin');
$routes->get('auth/logout', 'Auth::logout');

// Route untuk Dashboard
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

// Route untuk API using resource
$routes->group('api', ['namespace' => 'App\Controllers\Api', 'filter' => 'auth'], function ($routes) {
    $routes->resource('users', ['controller' => 'UserController', 'filter' => 'role:admin']);
    $routes->resource('instansi', ['controller' => 'InstansiController']);
    $routes->resource('kerjasama', ['controller' => 'KerjasamaController']);
    $routes->resource('program', ['controller' => 'ProgramController']);
    $routes->resource('luaran', ['controller' => 'LuaranController']);
    $routes->resource('aktivitas_kerjasama', ['controller' => 'AktivitasKerjasamaController']);
    $routes->resource('dokumen_kerjasama', ['controller' => 'DokumenKerjasamaController']);
    $routes->resource('penggiat_kerjasama', ['controller' => 'PenggiatKerjasamaController']);
    $routes->resource('pengajuan_kerjasama', ['controller' => 'PengajuanKerjasamaController']);

    // Custom routes for data and delete-all
    $routes->post('users/data', 'UserController::data', ['filter' => 'role:admin']);
    $routes->post('users/delete-all', 'UserController::deleteAll', ['filter' => 'role:admin']);
    $routes->post('instansi/data', 'InstansiController::data');
    $routes->post('instansi/delete-all', 'InstansiController::deleteAll', ['filter' => 'role:admin']);
    $routes->post('kerjasama/data', 'KerjasamaController::data');
    $routes->post('kerjasama/delete-all', 'KerjasamaController::deleteAll', ['filter' => 'role:admin']);
    $routes->post('program/data', 'ProgramController::data');
    $routes->post('program/delete-all', 'ProgramController::deleteAll', ['filter' => 'role:admin']);
    $routes->post('luaran/data', 'LuaranController::data');
    $routes->post('luaran/delete-all', 'LuaranController::deleteAll', ['filter' => 'role:admin']);
    $routes->post('aktivitas_kerjasama/data', 'AktivitasKerjasamaController::data');
    $routes->post('aktivitas_kerjasama/deleteAll', 'AktivitasKerjasamaController::deleteAll', ['filter' => 'role:admin']);
    $routes->post('dokumen_kerjasama/data', 'DokumenKerjasamaController::data');
    $routes->post('dokumen_kerjasama/deleteAll', 'DokumenKerjasamaController::deleteAll', ['filter' => 'role:admin']);
    $routes->post('penggiat_kerjasama/data', 'PenggiatKerjasamaController::data');
    $routes->post('penggiat_kerjasama/deleteAll', 'PenggiatKerjasamaController::deleteAll', ['filter' => 'role:admin']);
    $routes->post('pengajuan_kerjasama/data', 'PengajuanKerjasamaController::data');
    $routes->post('pengajuan_kerjasama/delete-all', 'PengajuanKerjasamaController::deleteAll', ['filter' => 'role:admin']);

    // New route for combined Kerjasama form submission
    $routes->post('kerjasama/combined', 'KerjasamaController::combined', ['filter' => 'role:admin,admin_jurusan']);
    $routes->post('kerjasama/combined_edit/(:num)', 'KerjasamaController::combined_edit/$1', ['filter' => 'role:admin,admin_jurusan']);
});

// Route untuk UI dengan filter auth dan role
$routes->group('user', ['filter' => ['auth', 'role:admin']], function ($routes) {
    $routes->get('/', 'User::index');
    $routes->get('create', 'User::create');
    $routes->get('edit/(:num)', 'User::edit/$1');
});

$routes->group('instansi', ['filter' => ['auth', 'role:admin,wakil_direktur']], function ($routes) {
    $routes->get('/', 'Instansi::index');
    $routes->get('create', 'Instansi::create', ['filter' => 'role:admin']);
    $routes->get('edit/(:num)', 'Instansi::edit/$1', ['filter' => 'role:admin']);
});

$routes->group('kerjasama', ['filter' => ['auth', 'role:admin,wakil_direktur,admin_jurusan']], function ($routes) {
    $routes->get('/', 'Kerjasama::index');
    $routes->get('create', 'Kerjasama::create', ['filter' => 'role:admin,admin_jurusan']);
    $routes->get('edit/(:num)', 'Kerjasama::edit/$1', ['filter' => 'role:admin,admin_jurusan']);
});

$routes->group('program', ['filter' => ['auth', 'role:admin,wakil_direktur']], function ($routes) {
    $routes->get('/', 'Program::index');
    $routes->get('create', 'Program::create', ['filter' => 'role:admin']);
    $routes->get('edit/(:num)', 'Program::edit/$1', ['filter' => 'role:admin']);
});

$routes->group('luaran', ['filter' => ['auth', 'role:admin,wakil_direktur']], function ($routes) {
    $routes->get('/', 'Luaran::index');
    $routes->get('create', 'Luaran::create', ['filter' => 'role:admin']);
    $routes->get('edit/(:num)', 'Luaran::edit/$1', ['filter' => 'role:admin']);
});

$routes->group('aktivitas_kerjasama', ['filter' => ['auth', 'role:admin,wakil_direktur']], function ($routes) {
    $routes->get('/', 'AktivitasKerjasama::index');
    $routes->get('create', 'AktivitasKerjasama::create', ['filter' => 'role:admin']);
    $routes->get('edit/(:num)', 'AktivitasKerjasama::edit/$1', ['filter' => 'role:admin']);
});

$routes->group('dokumen_kerjasama', ['filter' => ['auth', 'role:admin,wakil_direktur']], function ($routes) {
    $routes->get('/', 'DokumenKerjasama::index');
    $routes->get('create', 'DokumenKerjasama::create', ['filter' => 'role:admin']);
    $routes->get('edit/(:num)', 'DokumenKerjasama::edit/$1', ['filter' => 'role:admin']);
});

$routes->group('penggiat_kerjasama', ['filter' => ['auth', 'role:admin,wakil_direktur']], function ($routes) {
    $routes->get('/', 'PenggiatKerjasama::index');
    $routes->get('create', 'PenggiatKerjasama::create', ['filter' => 'role:admin']);
    $routes->get('edit/(:num)', 'PenggiatKerjasama::edit/$1', ['filter' => 'role:admin']);
});

$routes->group('pengajuan_kerjasama', ['filter' => ['auth', 'role:admin,wakil_direktur']], function ($routes) {
    $routes->get('/', 'PengajuanKerjasama::index');
    $routes->get('create', 'PengajuanKerjasama::create', ['filter' => 'role:admin']);
    $routes->get('edit/(:num)', 'PengajuanKerjasama::edit/$1', ['filter' => 'role:admin']);
});
