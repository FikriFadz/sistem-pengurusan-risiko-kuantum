<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RisikoController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\AsetController;
use App\Http\Controllers\AgensiController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');
    Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.post');
    Route::get('/daftar', [PenggunaController::class, 'daftar'])->name('pengguna.daftar');
    Route::post('/daftar', [PenggunaController::class, 'store'])->name('pengguna.store');
});

Route::post('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Global Dashboard Redirector
Route::middleware('auth')->get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } else {
        return redirect()->route('agensi.dashboard');
    }
})->name('dashboard');

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Becomes: admin.dashboard
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');

    // Becomes: admin.pengguna.index, etc.
    Route::resource('pengguna', PenggunaController::class);

    // Becomes: admin.risiko.index
    Route::get('/risiko', [RisikoController::class, 'index'])->name('risiko.index');
    Route::get('/risiko/laporan', [RisikoController::class, 'laporan'])->name('risiko.laporan');
    Route::get('/risiko/{daftarRisiko}', [RisikoController::class, 'show'])->name('risiko.show');
    Route::get('/risiko/{daftarRisiko}/download-csv', [RisikoController::class, 'downloadCSV'])->name('risiko.download-csv');
    Route::get('/risiko/{daftarRisiko}/download-pdf', [RisikoController::class, 'downloadPDF'])->name('risiko.download-pdf');
    Route::get('/risiko/bulk-download/pdf', [RisikoController::class, 'bulkDownloadPDF'])->name('risiko.bulk-download-pdf');
    Route::get('/risiko/bulk-download/csv', [RisikoController::class, 'bulkDownloadCSV'])->name('risiko.bulk-download-csv');

    // Becomes: admin.data.xxx
    Route::prefix('data')->name('data.')->group(function () {
        Route::get('/kategori-risiko', [DataController::class, 'kategoriRisiko'])->name('kategori-risiko');
        Route::post('/kategori-risiko', [DataController::class, 'storeKategoriRisiko'])->name('kategori-risiko.store');
        Route::put('/kategori-risiko/{kategori}', [DataController::class, 'updateKategoriRisiko'])->name('kategori-risiko.update');
        Route::delete('/kategori-risiko/{kategori}', [DataController::class, 'destroyKategoriRisiko'])->name('kategori-risiko.destroy');

        Route::get('/sub-kategori-risiko', [DataController::class, 'subKategoriRisiko'])->name('sub-kategori-risiko');
        Route::post('/sub-kategori-risiko', [DataController::class, 'storeSubKategoriRisiko'])->name('sub-kategori-risiko.store');
        Route::put('/sub-kategori-risiko/{subKategori}', [DataController::class, 'updateSubKategoriRisiko'])->name('sub-kategori-risiko.update');
        Route::delete('/sub-kategori-risiko/{subKategori}', [DataController::class, 'destroySubKategoriRisiko'])->name('sub-kategori-risiko.destroy');

        Route::get('/risiko', [DataController::class, 'risiko'])->name('risiko');
        Route::post('/risiko', [DataController::class, 'storeRisiko'])->name('risiko.store');
        Route::put('/risiko/{risiko}', [DataController::class, 'updateRisiko'])->name('risiko.update');
        Route::delete('/risiko/{risiko}', [DataController::class, 'destroyRisiko'])->name('risiko.destroy');

        Route::get('/kategori-punca-risiko', [DataController::class, 'kategoriPuncaRisiko'])->name('kategori-punca-risiko.index');
        Route::post('/kategori-punca-risiko', [DataController::class, 'storeKategoriPuncaRisiko'])->name('kategori-punca-risiko.store');
        Route::delete('/kategori-punca-risiko/{id}', [DataController::class, 'destroyKategoriPuncaRisiko'])->name('kategori-punca-risiko.destroy');

        Route::get('/punca-risiko', [DataController::class, 'puncaRisiko'])->name('punca-risiko');
        Route::post('/punca-risiko', [DataController::class, 'storePuncaRisiko'])->name('punca-risiko.store');
        Route::delete('/punca-risiko/{id}', [DataController::class, 'destroyPuncaRisiko'])->name('punca-risiko.destroy');

        Route::get('/jenis-aset', [DataController::class, 'jenisAset'])->name('jenis-aset');
        Route::post('/jenis-aset', [DataController::class, 'storeJenisAset'])->name('jenis-aset.store');
        Route::delete('/jenis-aset/{id}', [DataController::class, 'destroyJenisAset'])->name('jenis-aset.destroy');
    });

    // Becomes: admin.agensi.index
    Route::get('/agensi', [AgensiController::class, 'index'])->name('agensi.index');
});

// Agensi Routes
Route::middleware(['auth', 'agensi'])->prefix('agensi')->name('agensi.')->group(function () {
    // Becomes: agensi.dashboard
    Route::get('/dashboard', [DashboardController::class, 'agensiDashboard'])->name('dashboard');

    // Becomes: agensi.risiko.index, agensi.risiko.create, etc.
    Route::get('/risiko', [RisikoController::class, 'index'])->name('risiko.index');
    Route::get('/risiko/daftar', [RisikoController::class, 'create'])->name('risiko.create');
    Route::post('/risiko', [RisikoController::class, 'store'])->name('risiko.store');
    Route::get('/risiko/laporan', [RisikoController::class, 'laporan'])->name('risiko.laporan');
    Route::get('/risiko/{daftarRisiko}', [RisikoController::class, 'show'])->name('risiko.show');
    Route::get('/risiko/{daftarRisiko}/edit', [RisikoController::class, 'edit'])->name('risiko.edit');
    Route::put('/risiko/{daftarRisiko}', [RisikoController::class, 'update'])->name('risiko.update');
    Route::delete('/risiko/{daftarRisiko}', [RisikoController::class, 'destroy'])->name('risiko.destroy');
    Route::get('/risiko/{daftarRisiko}/download-csv', [RisikoController::class, 'downloadCSV'])->name('risiko.download-csv');
    Route::get('/risiko/{daftarRisiko}/download-pdf', [RisikoController::class, 'downloadPDF'])->name('risiko.download-pdf');
    Route::get('/risiko/bulk-download/pdf', [RisikoController::class, 'bulkDownloadPDF'])->name('risiko.bulk-download-pdf');
    Route::get('/risiko/bulk-download/csv', [RisikoController::class, 'bulkDownloadCSV'])->name('risiko.bulk-download-csv');

    // Becomes: agensi.aset.index
    Route::resource('aset', AsetController::class);

    // Becomes: agensi.api.sub-kategori
    Route::get('/api/sub-kategori', [RisikoController::class, 'getSubKategori'])->name('api.sub-kategori');
    Route::get('/api/risiko-list', [RisikoController::class, 'getRisiko'])->name('api.risiko');
    Route::get('/api/punca-list', [RisikoController::class, 'getPuncaRisiko'])->name('api.punca');
});
