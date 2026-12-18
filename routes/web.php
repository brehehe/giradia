<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['namespace' => 'App\Http\Livewire\Auth'], function(){

    // Daftar
    // Route::get('/register', \Register::class);

    // Login
    Route::get('/login', \Login::class)->name('login');

});

Route::group(['middleware' => 'auth', 'namespace' => 'App\Http\Livewire\Admin'], function () {

    // Halaman Utama
    Route::get('/admin', \Admin\Admin::class, [LocationController::class]);

    // Halaman Warung
    Route::get('/admin/produk/{type}', \Warung\Warung::class);
    Route::get('/admin/subproduk/{type}/{id}', \Warung\Sub::class);

    // Halaman Data Paket
    Route::get('/admin/paket/{type}', \Paket\Paket::class);

    // Halaman Customer
    Route::get('/admin/customer/{type}', \Customer\Customer::class);

    // Halaman Configuration
    Route::get('/admin/konfigurasi/{type}', \Konfigurasi\Konfigurasi::class);

    // Halaman Area
    Route::get('/admin/area/{type}', \Area\Area::class);

    // Halaman Kelebihan
    Route::get('/admin/kelebihan/{type}', \Kelebihan\Kelebihan::class);

    // Halaman Fitur
    Route::get('/admin/fitur/{type}', \Fitur\Fitur::class);

    // Halaman Kategori
    Route::get('/admin/kategori/{type}', \Kategori\Kategori::class);

    // Halaman Portfolio
    Route::get('/admin/portfolio/{type}', \Portfolio\Portfolio::class);

    // Halaman Alamat
    Route::get('/admin/alamat/{type}', \Alamat\Alamat::class);

    // Halaman Kontak
    Route::get('/admin/kontak/{type}', \Kontak\Kontak::class);

    // Halaman Sosial Media
    Route::get('/admin/sosial/{type}', \Sosial\Sosial::class);

});

Route::group(['namespace' => 'App\Http\Livewire\Main'], function () {

    // Halaman Utama
    Route::get('/', \Main\Index::class);
    Route::get('/produk/{tipe}/{subtipe}', \Produk\Produk::class);
    Route::get('/portfolio', \Portfolio\Portfolio::class);
    Route::get('/tentang-kami', \TentangKami\TentangKami::class);

});
