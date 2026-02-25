<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Auth::login');

$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::proses');
$routes->get('/logout', 'Auth::logout');

$routes->get('/admin', 'Dashboard::admin');
$routes->get('/petugas', 'Dashboard::petugas');

$routes->get('/auth/hash', 'Auth::hash');


// =======================
// ✅ GOOGLE BOOKS ROUTES
// =======================

// halaman pencarian google books
$routes->get('admin/buku/google', 'Buku::cariGoogle');

// proses import buku dari google
$routes->get('admin/buku', 'Buku::index');
$routes->get('admin/buku/google', 'Buku::cariGoogle');
$routes->post('admin/buku/import', 'Buku::importGoogle');


// update data google (kalau kamu pakai)
$routes->get('buku/updateDataGoogle', 'Buku::updateDataGoogle');
$routes->get('buku/updateDataGoogleBos', 'Buku::updateDataGoogleBos');
$routes->get('admin/buku/update-google', 'Buku::updateSemuaDariGoogle');
$routes->get('/buku-perpus/update-google', 'Buku::updateSemuaDariGoogle');
$routes->get('buku/updateSemuaDariGoogle', 'Buku::updateSemuaDariGoogle');
$routes->get('buku', 'Buku::index');
// =======================
// GURU ROUTES
// =======================
$routes->get('/guru', 'Guru::index');
$routes->get('/guru/profil', 'Guru::profil');
$routes->post('/guru/update-profil', 'Guru::updateProfil');
$routes->get('/guru/peminjaman', 'Guru::peminjaman');
$routes->get('/guru/pinjaman', 'Guru::pinjaman');
$routes->get('/guru/notifikasi', 'Guru::notifikasi');


// =======================
// SISWA ROUTES
// =======================
$routes->get('/siswa', 'Siswa::index');
$routes->get('/siswa/about', 'Siswa::about');
$routes->get('/siswa/profil', 'Siswa::profil');
$routes->post('/siswa/update-profil', 'Siswa::updateProfil');


// =======================
// BUKU UMUM
// =======================
$routes->get('/buku', 'Buku::index');
$routes->get('/buku/tambah', 'Buku::tambah');
$routes->post('/buku/simpan', 'Buku::simpan');
$routes->get('/buku/edit/(:num)', 'Buku::edit/$1');
$routes->post('/buku/update/(:num)', 'Buku::update/$1');
$routes->get('/buku/hapus/(:num)', 'Buku::hapus/$1');

$routes->get('/buku/sync', 'Buku::sync');
$routes->get('/buku/sync/(:num)', 'Buku::sync/$1');

$routes->get('/buku/export/pdf', 'Buku::exportPdf');
$routes->get('/buku/export/excel', 'Buku::exportExcel');


// =======================
// BUKU BOS
// =======================
$routes->get('/buku-bos', 'Buku::bos');
$routes->get('/buku-bos/tambah', 'Buku::tambahBos');
$routes->post('/buku-bos/simpan', 'Buku::simpanBos');


// =======================
// BUKU PERPUSTAKAAN (ASLI)
// =======================
$routes->get('/buku-perpus', 'Buku::perpus');
$routes->get('/buku-perpus/tambah', 'Buku::tambahPerpus');
$routes->post('/buku-perpus/simpan', 'Buku::simpanPerpus');
$routes->get('/buku-perpus/edit/(:num)', 'Buku::editPerpus/$1');
$routes->post('/buku-perpus/update/(:num)', 'Buku::updatePerpus/$1');
$routes->get('/buku-perpus/hapus/(:num)', 'Buku::hapusPerpus/$1');


// =======================
// ALIAS BUKU PERPUSTAKAAN
// =======================
$routes->get('/buku-perpustakaan', 'Buku::perpustakaan');
$routes->get('/buku-perpustakaan/tambah', 'Buku::tambahPerpustakaan');
$routes->post('/buku-perpustakaan/simpan', 'Buku::simpanPerpustakaan');


// =======================
// DASHBOARD
// =======================
$routes->get('/dashboard', 'Dashboard::index');


// =======================
// PEMINJAMAN SISTEM
// =======================

// siswa - peminjaman (BOS dan Perpustakaan)
$routes->get('/siswa/peminjaman', 'PeminjamanSiswa::index');
$routes->get('/siswa/peminjaman/(:alpha)', 'PeminjamanSiswa::index/$1');
$routes->post('/siswa/peminjaman/pinjam', 'PeminjamanSiswa::pinjam');
$routes->get('/siswa/peminjaman/pinjam/(:num)', 'PeminjamanSiswa::pinjam/$1');

$routes->get('/siswa/pinjaman', 'Dashboard::pinjaman');
$routes->get('/siswa/notifikasi', 'Dashboard::notifikasi');

// guru - peminjaman (BOS dan Perpustakaan)
$routes->get('/guru/peminjaman', 'Guru::peminjaman');
$routes->get('/guru/peminjaman/(:alpha)', 'Guru::peminjaman/$1');

// admin/petugas
$routes->get('/peminjaman', 'Peminjaman::index');
$routes->post('/peminjaman/simpan', 'Peminjaman::simpan');
$routes->get('/peminjaman/kembali/(:num)', 'Peminjaman::kembali/$1');
$routes->get('/peminjaman/setujui/(:num)', 'Peminjaman::setujui/$1');
$routes->get('/peminjaman/tolak/(:num)', 'Peminjaman::tolak/$1');
$routes->get('/peminjaman/update-status', 'Peminjaman::updateStatus');

// export peminjaman
$routes->get('/peminjaman/export/pdf', 'Peminjaman::exportPdf');
$routes->get('/peminjaman/export/excel', 'Peminjaman::exportExcel');
