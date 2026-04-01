<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Menampilkan halaman login [cite: 3]
Route::get('/login', [AuthController::class, 'login']);

// Menerima submit dari halaman login [cite: 4]
Route::post('/auth', [AuthController::class, 'auth']);

// Menampilkan halaman registrasi [cite: 6]
Route::get('/registration', [AuthController::class, 'registration']);

// Menerima submit dari halaman registrasi [cite: 7]
Route::post('/register', [AuthController::class, 'register']);

// Menampilkan halaman home [cite: 8]
Route::get('/home', [AuthController::class, 'home']);

// Proses logout [cite: 10]
Route::get('/logout', [AuthController::class, 'logout']);