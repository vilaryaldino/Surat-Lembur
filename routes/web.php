<?php

use App\Http\Controllers\LemburMasterDetailController;
use App\Http\Controllers\LemburSingleController;
use Illuminate\Support\Facades\Route;

// Konsep 1: Single Data (1 Pegawai & 1 Tanggal Lembur)
Route::get('/', [LemburSingleController::class, 'index'])
    ->name('lembur.single.index');

Route::post('/lembur-single', [LemburSingleController::class, 'store'])
    ->name('lembur.single.store');

// Konsep 2: Master-Detail (1 Surat Lembur Banyak Pegawai)
Route::get('/lembur-master-detail', [LemburMasterDetailController::class, 'index'])
    ->name('lembur.master_detail.index');

Route::post('/lembur-master-detail', [LemburMasterDetailController::class, 'store'])
    ->name('lembur.master_detail.store');

// Shared API Pegawai by Divisi
Route::get('/api/pegawai-by-divisi/{id_divisi}', [LemburSingleController::class, 'getPegawaiByDivisi'])
    ->name('api.pegawai.by_divisi');
