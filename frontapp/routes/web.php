<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ActivityController;
use Illuminate\Support\Facades\Route;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Halaman Analisa (Upload)
Route::get('/analisa', [ActivityController::class, 'create'])->name('analisa.create');
Route::post('/analisa', [ActivityController::class, 'store'])->name('analisa.store');

// History
Route::get('/history', [ActivityController::class, 'index'])->name('history.index');

// Detail Aktivitas
Route::get('/activity/{id}', [ActivityController::class, 'show'])->name('activity.show');

// AJAX: Cek status aktivitas (polling)
Route::get('/api/activity/{id}/status', [ActivityController::class, 'status'])->name('activity.status');
