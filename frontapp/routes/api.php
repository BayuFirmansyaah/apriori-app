<?php

use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Route;

/**
 * API Routes untuk komunikasi Python → Laravel.
 * Prefix /api sudah ditambahkan otomatis oleh Laravel.
 */

// Update status aktivitas
Route::post('/activity/{id}/status', [ApiController::class, 'updateStatus']);

// Simpan association rules
Route::post('/activity/{id}/rules', [ApiController::class, 'storeRules']);

// Simpan report
Route::post('/activity/{id}/report', [ApiController::class, 'storeReport']);

// Simpan pipeline logs (debug/profiling)
Route::post('/activity/{id}/logs', [ApiController::class, 'storeLogs']);
