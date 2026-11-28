<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/mahasiswa', [MahasiswaController::class, 'apiIndex']);
Route::get('/mahasiswa/{id}', [MahasiswaController::class, 'apiShow']);
Route::post('/mahasiswa', [MahasiswaController::class, 'apiStore']);
Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'apiUpdate']);
Route::patch('/mahasiswa/{id}', [MahasiswaController::class, 'apiUpdate']);
Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'apiDestroy']);