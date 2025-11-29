<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController; // <-- Impor ini

// Halaman Home (Tugas kamu)
Route::get('/', [HomeController::class, 'index'])->name('home');

// --- Route Dummy (agar header bisa diklik) ---
// Nanti ini akan dihapus dan diganti oleh teman-temanmu
Route::get('/media', function() {
    return 'Halaman Media (soon)';
})->name('media.index');

Route::get('/rutinitas', function() {
    return 'Halaman Rutinitas (soon)';
})->name('rutinitas.index');

Route::get('/jadwal', function() {
    return 'Halaman Jadwal (soon)';
})->name('jadwal.index');