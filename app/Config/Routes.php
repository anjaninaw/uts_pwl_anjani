<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('mahasiswa', 'Mahasiswa::index');
$routes->get('mahasiswa/ambilData', 'Mahasiswa::ambilData');
$routes->post('mahasiswa/simpan', 'Mahasiswa::simpan');
