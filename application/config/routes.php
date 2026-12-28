<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'dashboard';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['katalog'] = 'produk_controller/index';
$route['kategori/(:any)'] = 'produk_controller/kategori/$1';
$route['produk/(:any)'] = 'produk_controller/detail/$1';

$route['login'] = 'pelanggan_controller/login';
$route['register'] = 'pelanggan_controller/register';
$route['logout'] = 'pelanggan_controller/logout';
$route['profil'] = 'pelanggan_controller/profil';

$route['keranjang'] = 'keranjang_controller/index';
$route['keranjang/tambah'] = 'keranjang_controller/tambah';
$route['keranjang/ubah'] = 'keranjang_controller/ubah';
$route['keranjang/hapus'] = 'keranjang_controller/hapus';
$route['checkout'] = 'checkout_controller/index';

$route['pesanan'] = 'pesanan_controller/index';
$route['pembayaran/bukti/(:any)'] = 'pembayaran_controller/bukti/$1';
$route['pembayaran/(:any)'] = 'pembayaran_controller/index/$1';

$route['admin'] = 'administrator/admin_dashboard_controller/index';
$route['admin/login'] = 'administrator/admin_auth_controller/index';
$route['admin/logout'] = 'administrator/admin_auth_controller/logout';

$route['admin/kategori'] = 'administrator/kategori_controller/index';
$route['admin/kategori/tambah'] = 'administrator/kategori_controller/tambah_kategori';
$route['admin/kategori/ubah/(:any)'] = 'administrator/kategori_controller/ubah_kategori/$1';
$route['admin/kategori/hapus/(:any)'] = 'administrator/kategori_controller/hapus_kategori/$1';

$route['admin/produk'] = 'administrator/produk_controller/index';
$route['admin/produk/tambah'] = 'administrator/produk_controller/tambah_produk';
$route['admin/produk/ubah/(:any)'] = 'administrator/produk_controller/ubah_produk/$1';
$route['admin/produk/hapus/(:any)'] = 'administrator/produk_controller/hapus_produk/$1';
$route['admin/produk/gambar_utama/(:any)'] = 'administrator/produk_controller/gambar_utama/$1';
$route['admin/produk/hapus_gambar/(:any)'] = 'administrator/produk_controller/hapus_gambar/$1';

$route['admin/pelanggan'] = 'administrator/admin_pelanggan_controller/index';

$route['admin/pesanan'] = 'administrator/admin_pesanan_controller/index';
$route['admin/pesanan/cetak/(:any)'] = 'administrator/admin_pesanan_controller/cetak_struk/$1';
$route['admin/pesanan/bukti/(:any)'] = 'administrator/admin_pesanan_controller/bukti/$1';
$route['admin/pesanan/input-kirim/(:any)'] = 'administrator/admin_pesanan_controller/input_pengiriman/$1';
$route['admin/pesanan/data-kirim/(:any)'] = 'administrator/admin_pesanan_controller/data_kirim/$1';
$route['admin/pesanan/cetak-kirim/(:any)'] = 'administrator/admin_pesanan_controller/cetak_kirim/$1';

$route['admin/laporan'] = 'administrator/admin_laporan_controller/index';
