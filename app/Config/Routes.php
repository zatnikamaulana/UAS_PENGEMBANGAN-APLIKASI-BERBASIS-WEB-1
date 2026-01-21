<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// USER
use App\Controllers\User\Home;

$routes->get('hash', function () {
    echo password_hash('admin123', PASSWORD_DEFAULT);
});


// USER
$routes->get('/', [Home::class, 'index']);
$routes->get('/about', [Home::class, 'about']);
$routes->get('/layanan', [Home::class, 'layanan']);
$routes->get('/mekanik', [Home::class, 'mekanik']);
$routes->get('/kontak', [Home::class, 'kontak']);
$routes->get('/Produk', [Home::class, 'produk']);
$routes->get('/project', [Home::class, 'project']);

$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::process');
$routes->get('logout', 'AuthController::logout');




$routes->group('admin', function ($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');




    $routes->get('barang', 'Admin\Barang::index');
    $routes->post('barang/store', 'Admin\Barang::store');
    $routes->post('barang/update', 'Admin\Barang::update');
    $routes->post('barang/delete', 'Admin\Barang::delete');

    $routes->get('jasa', 'Admin\Jasa::index');
    $routes->post('jasa/store', 'Admin\Jasa::store');
    $routes->post('jasa/update', 'Admin\Jasa::update');
    $routes->post('jasa/delete', 'Admin\Jasa::delete');

    $routes->get('project', 'Admin\Project::index');
    $routes->post('project/store', 'Admin\Project::store');
    $routes->post('project/update', 'Admin\Project::update');
    $routes->post('project/delete', 'Admin\Project::delete');
});
