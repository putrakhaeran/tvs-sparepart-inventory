<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OutgoingRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/sparepart', [DashboardController::class, 'index'])
        ->name('sparepart.index');

    Route::get('/barang-keluar', [OutgoingRequestController::class, 'index'])
        ->name('outgoing.index');

    Route::get('/barang-keluar/buat', [OutgoingRequestController::class, 'create'])
        ->name('outgoing.create');

    Route::post('/barang-keluar', [OutgoingRequestController::class, 'store'])
        ->name('outgoing.store');

    Route::post('/barang-keluar/{outgoingRequest}/keluarkan', [OutgoingRequestController::class, 'issue'])
        ->name('outgoing.issue');
});