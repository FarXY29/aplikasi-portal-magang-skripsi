<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceDisputeController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\Peserta\ApplicationController as PesertaApplicationController;
use App\Http\Controllers\Peserta\DashboardController as PesertaDashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:peserta'])->prefix('peserta')->name('peserta.')->group(function () {
    Route::get('/dashboard', [PesertaDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/daftar/{id}', [PesertaApplicationController::class, 'showApplyForm'])->name('daftar.form');
    Route::post('/daftar/{id}', [PesertaApplicationController::class, 'storeApplication'])->name('daftar');
    Route::resource('logbook', LogbookController::class);
    Route::get('/logbook-print/{id?}', [LogbookController::class, 'print'])->name('logbook.print');
    Route::get('/sertifikat/{id?}', [PesertaDashboardController::class, 'downloadCertificate'])->name('sertifikat');
    Route::get('/download-nilai/{id}', [PesertaDashboardController::class, 'downloadTranskrip'])->name('download.nilai');
    Route::get('/loa/{id}', [PesertaDashboardController::class, 'downloadLoA'])->name('loa.download');
    Route::get('/id-card/{id}', [PesertaDashboardController::class, 'downloadIdCard'])->name('id_card.download');
    Route::get('/penempatan-otomatis', [PesertaApplicationController::class, 'showAutomaticApplyForm'])->name('apply_automatic.form');
    Route::post('/penempatan-otomatis', [PesertaApplicationController::class, 'storeAutomaticApplication'])->name('apply_automatic.store');
    Route::post('/saran/{id}', [PesertaApplicationController::class, 'submitSaran'])->name('saran.store');
    Route::post('/lamaran/{id}/batal', [PesertaDashboardController::class, 'cancelApplication'])->name('lamaran.batal');

    Route::get('/absensi', [AttendanceController::class, 'index'])->name('absensi.index');

    // Anti-fraud: challenge nonce untuk clock-in/clock-out (single-use, short-lived)
    Route::get('/absensi/challenge', [AttendanceController::class, 'challenge'])
        ->middleware('throttle:attendance-challenge')
        ->name('absensi.challenge');

    Route::post('/absen/masuk', [AttendanceController::class, 'store'])
        ->middleware('throttle:attendance-clock')
        ->name('absen.masuk');
    Route::post('/absen/pulang', [AttendanceController::class, 'clockOut'])
        ->middleware('throttle:attendance-clock')
        ->name('absen.pulang');
    Route::post('/absen/izin', [AttendanceController::class, 'permission'])->name('absen.izin');
    Route::post('/absensi/{attendance}/dispute', [AttendanceDisputeController::class, 'store'])->name('absensi.dispute');
});

Route::middleware(['auth', 'role:peserta', 'throttle:availability-check'])->group(function () {
    Route::post('/magang/check-availability/{id}', [PesertaApplicationController::class, 'checkAvailability'])
        ->name('magang.check.availability');
});
