<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardMahasiswaController;
use App\Http\Controllers\JadwalMahasiswaController;
use App\Http\Controllers\KrsMahasiswaController;
use App\Http\Controllers\KhsMahasiswaController;
use App\Http\Controllers\SuratMahasiswaController;
use App\Http\Controllers\TaMahasiswaController;
use App\Http\Controllers\NotifikasiMahasiswaController;

Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {

    Route::get('/dashboard', [DashboardMahasiswaController::class, 'index'])->name('dashboard');

    Route::get('/jadwal', [JadwalMahasiswaController::class, 'index'])->name('jadwal');

    // KRS Routing
    Route::get('/krs', [KrsMahasiswaController::class, 'index'])->name('krs.index');
    Route::post('/krs', [KrsMahasiswaController::class, 'store'])->name('krs.store');
    Route::delete('/krs/{id}', [KrsMahasiswaController::class, 'destroy'])->name('krs.delete');
    Route::post('/krs/submit', [KrsMahasiswaController::class, 'submit'])->name('krs.submit');

    // KHS / Nilai
    Route::get('/khs', [KhsMahasiswaController::class, 'index'])->name('khs.index');
    Route::get('/khs/download', [KhsMahasiswaController::class, 'download'])->name('khs.download');

    // Surat Akademik
    Route::get('/surat', [SuratMahasiswaController::class, 'index'])->name('surat.index');
    Route::post('/surat', [SuratMahasiswaController::class, 'store'])->name('surat.store');

    // Tugas Akhir
    Route::get('/ta', [TaMahasiswaController::class, 'index'])->name('ta.index');
    Route::post('/ta', [TaMahasiswaController::class, 'store'])->name('ta.store');

    // Notifikasi
    Route::get('/notifikasi', [NotifikasiMahasiswaController::class, 'index'])->name('notifikasi');
});

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
