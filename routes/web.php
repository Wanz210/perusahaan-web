<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController; // Import PageController
use App\Http\Controllers\ServiceController; // Jangan lupa import

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Rute untuk Halaman Home
Route::get('/', [PageController::class, 'home'])->name('home');

// Rute untuk Halaman Tentang Kami
Route::get('/tentang', [PageController::class, 'tentang'])->name('tentang');

Route::resource('services', ServiceController::class);
