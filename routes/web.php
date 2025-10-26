<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RiwayatKesehatanController;

// Prefix: /api/
Route::get('/kesehatan', [RiwayatKesehatanController::class, 'index']);
Route::get('/kesehatan/{nik}', [RiwayatKesehatanController::class, 'show']);
Route::post('/kesehatan', [RiwayatKesehatanController::class, 'store']);
