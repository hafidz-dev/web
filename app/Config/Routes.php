<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'peserta::index');
$routes->get('peserta', 'Peserta::index');
$routes->post('peserta/simpan', 'Peserta::simpan');
$routes->get('peserta/hapus/(:num)', 'Peserta::hapus/$1');
$routes->post('peserta/simpan', 'Peserta::simpan');
$routes->get('peserta/getKabupaten/(:num)', 'Peserta::getKabupaten/$1');