<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DiagnosisController;
use App\Http\Controllers\GangguanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');

Route::get('/diagnosis', fn () => redirect()->route('diagnosis.pilih'))->name('diagnosis');
Route::get('/diagnosis/pilih-gejala', [DiagnosisController::class, 'pilihGejala'])->name('diagnosis.pilih');
Route::post('/diagnosis/proses', [DiagnosisController::class, 'proses'])->name('diagnosis.proses');
Route::get('/diagnosis/hasil', [DiagnosisController::class, 'hasil'])->name('diagnosis.hasil');
Route::get('/diagnosis/penjelasan', [DiagnosisController::class, 'penjelasan'])->name('diagnosis.penjelasan');
Route::post('/diagnosis/ulang', [DiagnosisController::class, 'ulang'])->name('diagnosis.ulang');

Route::get('/daftar-gangguan', [GangguanController::class, 'index'])->name('gangguan.index');
