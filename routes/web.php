<?php

use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return view('index');
});

// Daftar halaman RestoRasa
$halaman = [
    'index.html' => 'index',
    'login.html' => 'login',
    'register.html' => 'register',
    'reservasi.html' => 'reservasi',
    'meja.html' => 'meja',
    'menu.html' => 'menu',
    'paket.html' => 'paket',
    'pesan.html' => 'pesan',
    'checkout.html' => 'checkout',
    'konfirmasi.html' => 'konfirmasi',
];

// Membuat route untuk setiap halaman
foreach ($halaman as $url => $view) {
    Route::view('/' . $url, $view);
}