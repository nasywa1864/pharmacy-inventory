<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\TransaksiController;

/* LOGIN */

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [LoginController::class, 'index'])->name('login');

Route::post('/login', [LoginController::class, 'authenticate']);

Route::middleware(['auth'])->group(function () {

    /* DASHBOARD */

    Route::get('/dashboard', [DashboardController::class, 'index']);

    /* OBAT */

    Route::get('/obat', [ObatController::class, 'index']);
    Route::get('/obat/create', [ObatController::class, 'create']);
    Route::post('/obat/store', [ObatController::class, 'store']);
    Route::get('/obat/edit/{id}', [ObatController::class, 'edit']);
    Route::put('/obat/update/{id}', [ObatController::class, 'update']);
    Route::delete('/obat/delete/{id}', [ObatController::class, 'destroy']);

    /* PELANGGAN */

    Route::get('/pelanggan', [PelangganController::class, 'index']);
    Route::get('/pelanggan/create', [PelangganController::class, 'create']);
    Route::post('/pelanggan/store', [PelangganController::class, 'store']);
    Route::get('/pelanggan/edit/{id}', [PelangganController::class, 'edit']);
    Route::put('/pelanggan/update/{id}', [PelangganController::class, 'update']);
    Route::delete('/pelanggan/delete/{id}', [PelangganController::class, 'destroy']);

    /* STOK */

    Route::get('/stok', [StokController::class, 'index']);
    Route::get('/stok/create', [StokController::class, 'create']);
    Route::post('/stok/store', [StokController::class, 'store']);
    Route::get('/stok/edit/{id}', [StokController::class, 'edit']);
    Route::put('/stok/update/{id}', [StokController::class, 'update']);
    Route::delete('/stok/delete/{id}', [StokController::class, 'destroy']);

    /* TRANSAKSI */

    Route::get('/transaksi', [TransaksiController::class, 'index']);
    Route::get('/transaksi/create', [TransaksiController::class, 'create']);
    Route::post('/transaksi/store', [TransaksiController::class, 'store']);
    Route::get('/transaksi/edit/{id}', [TransaksiController::class, 'edit']);
    Route::put('/transaksi/update/{id}', [TransaksiController::class, 'update']);
    Route::get('/transaksi/download/{id}', [TransaksiController::class, 'download']);

    /* LOGOUT */

    Route::post('/logout', [LoginController::class, 'logout']);
});