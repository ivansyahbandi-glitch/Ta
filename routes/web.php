<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\PengukuranFisikController;
use App\Http\Controllers\PresensiMakanController;
use App\Http\Controllers\RiwayatKesehatanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

// Landing page
Route::get('/', function () {
    return view('landing');
});

// Fallback dashboard -> redirect sesuai role
Route::get('/dashboard', function () {
    $route = match(auth()->user()->role) {
        'admin' => 'admin.dashboard',
        'guru' => 'guru.dashboard',
        'ortu' => 'ortu.dashboard',
        default => 'login',
    };
    return redirect()->route($route);
})->middleware(['auth'])->name('dashboard');

// === ADMIN ROUTES ===
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

    // CRUD Kelas
    Route::resource('kelas', KelasController::class);

    // CRUD Siswa
    Route::resource('siswa', SiswaController::class);

    // Pengukuran Fisik
    Route::resource('pengukuran', PengukuranFisikController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

    // Presensi Makan
    Route::resource('presensi', PresensiMakanController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

    // Riwayat Kesehatan Siswa
    Route::get('siswa/{siswa}/riwayat-kesehatan', [RiwayatKesehatanController::class, 'create'])->name('riwayat-kesehatan.create');
    Route::post('siswa/{siswa}/riwayat-kesehatan', [RiwayatKesehatanController::class, 'store'])->name('riwayat-kesehatan.store');

    // User Management
    Route::resource('users', UserController::class)->except(['show']);

    // Laporan
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/status-gizi', [LaporanController::class, 'statusGizi'])->name('laporan.status-gizi');
    Route::get('laporan/rekap-gizi', [LaporanController::class, 'rekapGizi'])->name('laporan.rekap-gizi');
    Route::get('laporan/presensi-makan', [LaporanController::class, 'presensiMakan'])->name('laporan.presensi-makan');
    Route::get('laporan/riwayat-presensi-siswa', [LaporanController::class, 'riwayatPresensiSiswa'])->name('laporan.riwayat-presensi-siswa');
    Route::get('laporan/rekap-presensi', [LaporanController::class, 'rekapPresensi'])->name('laporan.rekap-presensi');
});

// === GURU ROUTES ===
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'guru'])->name('dashboard');

    // Pengukuran Fisik
    Route::resource('pengukuran', PengukuranFisikController::class)->only(['index', 'create', 'store']);

    // Presensi Makan
    Route::resource('presensi', PresensiMakanController::class)->only(['index', 'create', 'store']);

    // Laporan
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/status-gizi', [LaporanController::class, 'statusGizi'])->name('laporan.status-gizi');
    Route::get('laporan/presensi-makan', [LaporanController::class, 'presensiMakan'])->name('laporan.presensi-makan');
    Route::get('laporan/riwayat-presensi-siswa', [LaporanController::class, 'riwayatPresensiSiswa'])->name('laporan.riwayat-presensi-siswa');
    Route::get('laporan/rekap-presensi', [LaporanController::class, 'rekapPresensi'])->name('laporan.rekap-presensi');
});

// === ORANG TUA ROUTES ===
Route::middleware(['auth', 'role:ortu'])->prefix('ortu')->name('ortu.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'ortu'])->name('dashboard');
});

// === API ROUTES (AJAX) ===
Route::middleware(['auth'])->group(function () {
    Route::get('/api/siswa-by-kelas', [PengukuranFisikController::class, 'getSiswaByKelas'])->name('api.siswa-by-kelas');
});

// Profile routes (Breeze default)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
