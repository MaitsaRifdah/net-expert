<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DiagnosisController;
use App\Http\Controllers\GangguanController;
use App\Http\Controllers\PakarController;
use App\Http\Controllers\PengetahuanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');

// ---------- Pengguna umum: hanya memasukkan gejala ----------
Route::get('/diagnosis', fn () => redirect()->route('diagnosis.pilih'))->name('diagnosis');
Route::get('/diagnosis/pilih-keluhan', [DiagnosisController::class, 'pilihKeluhan'])->name('diagnosis.pilih');
Route::post('/diagnosis/cerita', [DiagnosisController::class, 'cerita'])->name('diagnosis.cerita');
Route::post('/diagnosis/mulai', [DiagnosisController::class, 'mulai'])->name('diagnosis.mulai');
Route::get('/diagnosis/tanya', [DiagnosisController::class, 'tanya'])->name('diagnosis.tanya');
Route::post('/diagnosis/jawab', [DiagnosisController::class, 'jawab'])->name('diagnosis.jawab');
Route::post('/diagnosis/kembali', [DiagnosisController::class, 'kembali'])->name('diagnosis.kembali');
Route::get('/diagnosis/hasil', [DiagnosisController::class, 'hasil'])->name('diagnosis.hasil');
Route::get('/diagnosis/penjelasan', [DiagnosisController::class, 'penjelasan'])->name('diagnosis.penjelasan');
Route::post('/diagnosis/ulang', [DiagnosisController::class, 'ulang'])->name('diagnosis.ulang');

Route::get('/daftar-gangguan', [GangguanController::class, 'index'])->name('gangguan.index');
Route::get('/pakar', [PakarController::class, 'index'])->name('pakar.index');

// ---------- Login admin ----------
Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Basis pengetahuan: HANYA admin ----------
Route::middleware('auth')->prefix('pengetahuan')->name('pengetahuan.')->group(function () {
    Route::get('/', [PengetahuanController::class, 'index'])->name('index');
    Route::post('/gejala', [PengetahuanController::class, 'storeGejala'])->name('gejala.store');
    Route::post('/gangguan', [PengetahuanController::class, 'storeGangguan'])->name('gangguan.store');
    Route::post('/aturan', [PengetahuanController::class, 'storeAturan'])->name('aturan.store');
    Route::delete('/gejala/{gejala}', [PengetahuanController::class, 'destroyGejala'])->name('gejala.destroy');
    Route::delete('/gangguan/{gangguan}', [PengetahuanController::class, 'destroyGangguan'])->name('gangguan.destroy');
    Route::delete('/aturan/{aturan}', [PengetahuanController::class, 'destroyAturan'])->name('aturan.destroy');
});
