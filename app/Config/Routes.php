<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
/* $routes->get('/', 'Home::index');

$routes->get('/beranda', 'Home::index');

$routes->get('dosen', 'Dosen::index');

$routes->get('mata-kuliah', 'Matkul::index');

$routes->get('/tentang', 'Home::tentang');

$routes->get('mahasiswa', 'Mahasiswa::index'); */


$routes->get('/beranda', 'Home::index');

// Menampilkan seluruh mahasiswa
$routes->get('mahasiswa', 'Mahasiswa::index');
// Menampilkan formulir tambah
$routes->get('mahasiswa/create', 'Mahasiswa::create');
// Menyimpan data baru
$routes->post('mahasiswa/store', 'Mahasiswa::store');
// Menampilkan formulir edit
$routes->get('mahasiswa/edit/(:num)', 'Mahasiswa::edit/$1');
// Memproses perubahan data
$routes->post('mahasiswa/update/(:num)', 'Mahasiswa::update/$1');
// Menghapus data
$routes->post('mahasiswa/delete/(:num)', 'Mahasiswa::delete/$1');

// Menampilkan seluruh dosen
$routes->get('dosen', 'Dosen::index');
// Menampilkan formulir tambah
$routes->get('dosen/create', 'Dosen::create');
// Menyimpan data baru
$routes->post('dosen/store', 'Dosen::store');
// Menampilkan formulir edit
$routes->get('dosen/edit/(:num)', 'Dosen::edit/$1');
// Memproses perubahan data
$routes->post('dosen/update/(:num)', 'Dosen::update/$1');
// Menghapus data
$routes->post('dosen/delete/(:num)', 'Dosen::delete/$1');

// Menampilkan seluruh mata kuliah
$routes->get('mata-kuliah', 'Matkul::index');
// Menampilkan formulir tambah
$routes->get('mata-kuliah/create', 'Matkul::create');
// Menyimpan data baru
$routes->post('mata-kuliah/store', 'Matkul::store');
// Menampilkan formulir edit
$routes->get('mata-kuliah/edit/(:num)', 'Matkul::edit/$1');
// Memproses perubahan data
$routes->post('mata-kuliah/update/(:num)', 'Matkul::update/$1');
// Menghapus data
$routes->post('mata-kuliah/delete/(:num)', 'Matkul::delete/$1');