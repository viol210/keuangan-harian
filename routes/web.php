<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController;

// Rute Beranda
Route::get('/', function () {
    return view('welcome');
}); // <-- Pastikan ada kurung penutup dan titik koma di sini

// Rute Transaksi
Route::get('/transaksi', [TransaksiController::class, 'index']); 
Route::get('/transaksi/create', [TransaksiController::class, 'create']); 
Route::post('/transaksi', [TransaksiController::class, 'store']);