<?php

use Illuminate\Support\Facades\Route;
use Modules\Helpdesk\Http\Controllers\HelpdeskController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('helpdesks', HelpdeskController::class)->names('helpdesk');
});
Route::middleware(['auth', 'module.active:helpdesk'])
    ->name('helpdesk.')
    ->prefix('helpdesk')
    ->group(function() {

        // Dashboard HRIS
        Route::get('/', [HelpdeskController::class, 'dashboard'])->name('dashboard');

        Route::get('pelaporan', [HelpdeskController::class, 'index'])->name('pelaporan');
        Route::post('pelaporan-store', [HelpdeskController::class, 'store'])->name('pelaporan.store');
        Route::post('pelaporan-update', [HelpdeskController::class, 'update'])->name('pelaporan.update');

        
    });