<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Jadikan Controller Siswa sebagai halaman utama
$routes->get('/', 'Siswa::index');

// Rute untuk aksi tombol simpan, hapus, dan AJAX
$routes->post('/siswa/save', 'Siswa::save');
$routes->get('/siswa/delete/(:num)', 'Siswa::delete/$1');
$routes->post('/siswa/getKabkota', 'Siswa::getKabkota');
