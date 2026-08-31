<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\TestimoniController;
use App\Http\Controllers\Backend\FaqController;
use App\Http\Controllers\Backend\LinkEcomController;
use App\Http\Controllers\Frontend\FrontendController;

Route::get('/', [FrontendController::class, 'index'])->name('home');

Route::prefix('dashboard')->name('dashboard.')->group(function () {
    
    // 1. Halaman Utama Dashboard (URL: /backend/dashboard)
    Route::get('/', [DashboardController::class, 'index'])->name('index');

    // 2. Resource Modul
    Route::resource('faq', FaqController::class)->except(['show']);
    Route::resource('testimoni', TestimoniController::class)->except(['show']);
    Route::resource('link-ecom', LinkEcomController::class)->except(['show']);
});