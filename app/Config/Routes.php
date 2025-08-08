<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
//

$routes->get('menu', 'Home::menu');
$routes->get('/', 'Home::index');
$routes->get('home', 'Home::index');
$routes->get('kontak', 'Kontak::index');
$routes->get('/tentang', 'Tentang::index');
$routes->get('/lowongan', 'Lowongan::index');
$routes->get('/pendaftaran', 'Pendaftaran::index');
$routes->get('/layanan', 'Layanan::index');
$routes->get('/jadwal', 'Jadwal::index');
$routes->get('/latihan', 'Latihan::index');

// $routes->get('addres', 'Home::addres');

// $routes->post('simpan', 'FormController::simpan');

