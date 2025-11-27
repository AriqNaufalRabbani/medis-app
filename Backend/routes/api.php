<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\KunjunganController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/pasien/register', [PasienController::class, 'register']);

Route::get('/pasien/{no_rm}', [KunjunganController::class, 'findByRM']);
Route::post('/kunjungan/create', [KunjunganController::class, 'create']);
Route::get('/kunjungan/list', [KunjunganController::class, 'listKunjungan']);

Route::middleware('auth:sanctum')->get('/me', function (Request $request) {
    return $request->user();
});
