<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('biodata', [
        'nama' => 'Nur Komala Murti',
        'nim' => '251011701132',
        'prodi' => 'Sistem Informasi',
        'tugas' => 'Tugas Rekayasa web'
    ]);
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/register', function () {
    return view('register');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/beranda', function () {
    return view('page.beranda');
});

Route::get('/profile', function () {
    return view('page.profile');
});

Route::get('/about', function () {
    return view('page.about');
});

// CRUD Mahasiswa
Route::resource('mahasiswa', MahasiswaController::class);

// Halaman Frontend CRUD RESTful API
Route::view('/mahasiswa-api', 'mahasiswa.api-crud');