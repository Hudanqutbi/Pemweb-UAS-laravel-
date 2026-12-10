<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MenuController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\BundleController;
use App\Http\Controllers\PesananController;

// MENU
Route::get('/menu', [MenuController::class, 'index']);
Route::get('/menu/{id}', [MenuController::class, 'show']);

// MEJA
Route::get('/meja', [MejaController::class, 'index']);
Route::get('/meja/{id}', [MejaController::class, 'show']);

// PELANGGAN
Route::post('/register', [PelangganController::class, 'register']);
Route::post('/login', [PelangganController::class, 'login']);

// RESERVASI
Route::post('/reservasi', [ReservasiController::class, 'store']);
Route::get('/reservasi/{id}', [ReservasiController::class, 'show']);

// BUNDLE
Route::get('/paket', [BundleController::class, 'index']);
Route::get('/paket/{id}', [BundleController::class, 'show']);

// PESANAN
Route::get('/pesanan', [PesananController::class, 'index']);
Route::get('/pesanan/{id}', [PesananController::class, 'show']);
// CHECKOUT
Route::post('/checkout', [PesananController::class, 'checkout']);