<?php

use Illuminate\Support\Facades\Route;
use Modules\Hris\Http\Controllers\AdminController;
// Middleware 'role' memastikan hanya admin yang bisa mengelola konfigurasi
// Tambahkan middleware kustom jika Anda ingin memaksa user lewat Gate Modul terlebih dahulu
Route::middleware(['auth', 'module.active:hris'])
    ->name('hris.')
    ->prefix('hris')
    ->group(function() {

        // Dashboard HRIS
        Route::get('/', [AdminController::class, 'index'])->name('index');

        
    });