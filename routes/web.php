<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PjKudaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PmlController;
use App\Http\Controllers\PclController;
use App\Http\Controllers\KarkenMonitoringController;
use App\Http\Controllers\KarkenPengawasanController;
use App\Http\Controllers\KarkenPemeriksaanController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\WilayahKerjaController;

// ─────────────────────────────────────────────
// HALAMAN UTAMA — Pilih PJ Kuda (tanpa session)
// ─────────────────────────────────────────────
Route::get('/', [PjKudaController::class, 'index'])->name('home');
Route::get('/masuk/{pjKuda}', [PjKudaController::class, 'masuk'])->name('pj-kuda.masuk');
Route::get('/keluar', [PjKudaController::class, 'keluar'])->name('pj-kuda.keluar');

// ─────────────────────────────────────────────
// AREA PJ KUDA (butuh session)
// ─────────────────────────────────────────────
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Drill-down PML → PCL → Data
Route::get('/pml', [PmlController::class, 'index'])->name('pml.index');
Route::get('/pml/{pml}/pcl', [PclController::class, 'index'])->name('pcl.index');
Route::get('/pml/{pml}/pcl/{pcl}', [PclController::class, 'show'])->name('pcl.show');

// Karken Monitoring
Route::get('/pml/{pml}/pcl/{pcl}/monitoring',
    [KarkenMonitoringController::class, 'index'])->name('karken.monitoring');
Route::post('/pml/{pml}/pcl/{pcl}/monitoring',
    [KarkenMonitoringController::class, 'update'])->name('karken.monitoring.update');

// Karken Pengawasan
Route::get('/karken/pengawasan',
    [KarkenPengawasanController::class, 'create'])->name('karken.pengawasan');
Route::post('/karken/pengawasan',
    [KarkenPengawasanController::class, 'store'])->name('karken.pengawasan.store');

// Karken Pemeriksaan
Route::get('/karken/pemeriksaan',
    [KarkenPemeriksaanController::class, 'create'])->name('karken.pemeriksaan');
Route::post('/karken/pemeriksaan',
    [KarkenPemeriksaanController::class, 'store'])->name('karken.pemeriksaan.store');

// ─────────────────────────────────────────────
// AREA ADMIN / PUBLIK (tanpa session khusus)
// Bisa diakses siapapun yang membuka web
// ─────────────────────────────────────────────

// Import data wilayah (master global)
Route::get('/import', [ImportController::class, 'create'])->name('import.create');
Route::post('/import', [ImportController::class, 'store'])->name('import.store');

// Assign wilayah kerja PCL (dengan sistem rentang region)
Route::get('/wilayah-kerja', [WilayahKerjaController::class, 'index'])->name('wilayah-kerja.index');
// Route::post('/wilayah-kerja', [WilayahKerjaController::class, 'store'])->name('wilayah-kerja.store');
// Route::delete('/wilayah-kerja/{wilayahKerja}', [WilayahKerjaController::class, 'destroy'])->name('wilayah-kerja.destroy');

// AJAX endpoints
Route::post('/wilayah-kerja/preview', [WilayahKerjaController::class, 'preview'])->name('wilayah-kerja.preview');
Route::get('/wilayah-kerja/cari-region', [WilayahKerjaController::class, 'cariRegion'])->name('wilayah-kerja.cari');
