<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index']);

Route::get('/lokasi', [App\Http\Controllers\LokasiController::class, 'index']);
Route::get('/lokasi/create', [App\Http\Controllers\LokasiController::class, 'create']);
Route::post('/lokasi', [App\Http\Controllers\LokasiController::class, 'store']);
Route::get('/lokasi/{id}/edit', [App\Http\Controllers\LokasiController::class, 'edit']);
Route::put('/lokasi/{id}', [App\Http\Controllers\LokasiController::class, 'update']);
Route::delete('/lokasi/{id}', [App\Http\Controllers\LokasiController::class, 'destroy']);

Route::get('/korban', [App\Http\Controllers\KorbanController::class, 'index']);
Route::get('/korban/create', [App\Http\Controllers\KorbanController::class, 'create']);
Route::post('/korban', [App\Http\Controllers\KorbanController::class, 'store']);
Route::get('/korban/{id}/edit', [App\Http\Controllers\KorbanController::class, 'edit']);
Route::put('/korban/{id}', [App\Http\Controllers\KorbanController::class, 'update']);
Route::delete('/korban/{id}', [App\Http\Controllers\KorbanController::class, 'destroy']);

Route::get('/bantuan', [App\Http\Controllers\BantuanController::class, 'index']);
Route::get('/bantuan/create', [App\Http\Controllers\BantuanController::class, 'create']);
Route::post('/bantuan', [App\Http\Controllers\BantuanController::class, 'store']);
Route::get('/bantuan/{id}/edit', [App\Http\Controllers\BantuanController::class, 'edit']);
Route::put('/bantuan/{id}', [App\Http\Controllers\BantuanController::class, 'update']);
Route::delete('/bantuan/{id}', [App\Http\Controllers\BantuanController::class, 'destroy']);
