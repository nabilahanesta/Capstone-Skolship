<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeworkController;

Route::get('/', function () {
    return view('welcome');
});

// Route untuk Siswa
Route::get('/siswa', [DashboardController::class, 'indexSiswa']);
Route::get('/siswa/absensi', [DashboardController::class, 'showAbsensi']);

// Route untuk Lihat Jadwal Full
Route::get('/siswa/jadwal', [DashboardController::class, 'showJadwal']);

// Halaman Daftar Tugas (Akses Publik)
Route::get('/info-tugas', [HomeworkController::class, 'index'])->name('homework.index');


// Route untuk Orang Tua
Route::get('/orangtua', [DashboardController::class, 'indexOrangTua']);