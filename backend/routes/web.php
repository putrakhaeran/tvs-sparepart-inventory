<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncomingRequestController;
use App\Http\Controllers\OutgoingRequestController;
use App\Http\Controllers\SparepartController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/admin/home', function () {
        return view('admin.home');
    })->name('admin.home');

    Route::get('/sparepart', [SparepartController::class, 'index'])
        ->name('sparepart.index');

    Route::post('/sparepart/kategori', [
        SparepartController::class,
        'storeCategory',
    ])->name('sparepart.category.store');

    Route::get('/barang-masuk', [IncomingRequestController::class, 'index'])
        ->name('incoming.index');

    Route::get('/barang-masuk/upload-ocr', [IncomingRequestController::class, 'create'])
        ->name('incoming.ocr.create');

    Route::post('/barang-masuk/upload-ocr', [IncomingRequestController::class, 'extract'])
        ->name('incoming.ocr.extract');

    Route::post('/barang-masuk/konfirmasi-ocr', [IncomingRequestController::class, 'confirm'])
        ->name('incoming.ocr.confirm');

    Route::get('/barang-keluar', [OutgoingRequestController::class, 'index'])
        ->name('outgoing.index');

    Route::get('/barang-keluar/buat', [OutgoingRequestController::class, 'create'])
        ->name('outgoing.create');

    Route::post('/barang-keluar', [OutgoingRequestController::class, 'store'])
        ->name('outgoing.store');

    Route::post('/barang-keluar/{outgoingRequest}/keluarkan', [OutgoingRequestController::class, 'issue'])
        ->name('outgoing.issue');

    Route::post('/barang-keluar/{outgoingRequest}/tolak', [OutgoingRequestController::class, 'reject'])
        ->name('outgoing.reject');

    Route::post('/barang-masuk/penerimaan', [
        IncomingRequestController::class, 'receive',
    ])->name('incoming.receive');

    Route::post('/barang-masuk/validasi', [
        IncomingRequestController::class, 'validateReceipt',
    ])->name('incoming.validate');
});
