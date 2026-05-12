<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Kelulusan::index');
$routes->post('proses-cek', 'Kelulusan::prosesCek');

$routes->post('tracer/simpan', 'Tracer::simpan');

$routes->get('login', 'Auth::index');
$routes->post('auth/loginProcess', 'Auth::loginProcess');
$routes->get('logout', 'Auth::logout');

$routes->get('admin/dashboard', 'Admin::index');
$routes->get('kepsek/dashboard', 'Kepalasekolah::index');