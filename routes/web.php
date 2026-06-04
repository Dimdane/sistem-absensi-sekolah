<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Rute Halaman Portal (Landing Page)
Route::get('/', function () {
    return view('welcome'); // Hapus tanda '/' di depan welcome
});

// Rute Dashboard Utama
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rute Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Absensi Gerbang (Akses Publik / Scanner)
Route::get('/scan', [AbsensiController::class, 'index'])->name('scan.index');
Route::post('/scan', [AbsensiController::class, 'store'])->name('scan.store');

// Absensi Kelas (Khusus Guru/Akun Login)
Route::middleware(['auth'])->group(function () {
    Route::get('/kelas', [AbsensiController::class, 'kelasIndex'])->name('kelas.index');
    Route::post('/kelas/update', [AbsensiController::class, 'updateStatus'])->name('kelas.update');
});

// Master Data (Khusus Admin)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('siswa', SiswaController::class);
    Route::resource('guru', GuruController::class);
    Route::resource('mapel', MapelController::class);
    Route::resource('jadwal', JadwalController::class);

    // Rute Modul Laporan
    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [ReportController::class, 'cetak'])->name('laporan.cetak');
});

require __DIR__.'/auth.php';