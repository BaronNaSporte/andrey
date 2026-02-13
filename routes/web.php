<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminActivityLogController;
use App\Http\Controllers\AdminCropController;
use App\Http\Controllers\AdminLeadController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeadController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/leads', [LeadController::class, 'store'])->name('leads.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/', [AdminAuthController::class, 'dashboard'])->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('/crops-export', [AdminCropController::class, 'export'])->name('crops.export');
        Route::get('/crops-print', [AdminCropController::class, 'printView'])->name('crops.print');
        Route::resource('crops', AdminCropController::class)->except(['show']);

        Route::get('/leads-export', [AdminLeadController::class, 'export'])->name('leads.export');
        Route::get('/leads-print', [AdminLeadController::class, 'printView'])->name('leads.print');
        Route::get('/leads', [AdminLeadController::class, 'index'])->name('leads.index');
        Route::patch('/leads/{lead}/status', [AdminLeadController::class, 'updateStatus'])->name('leads.status');
        Route::delete('/leads/{lead}', [AdminLeadController::class, 'destroy'])->name('leads.destroy');

        Route::get('/logs', [AdminActivityLogController::class, 'index'])->name('logs.index');
    });
});
