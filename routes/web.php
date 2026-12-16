<?php

use App\Http\Controllers\LemburMasterDetailController;
use App\Http\Controllers\LemburSingleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LemburSingleController::class, 'index'])
    ->name('lembur.single.index');

Route::post('/lembur-single', [LemburSingleController::class, 'store'])
    ->name('lembur.single.store');

Route::get('/lembur-master-detail', [LemburMasterDetailController::class, 'index'])
    ->name('lembur.master_detail.index');

Route::post('/lembur-master-detail', [LemburMasterDetailController::class, 'store'])
    ->name('lembur.master_detail.store');

Route::get('/api/pegawai-by-divisi/{id_divisi}', [LemburSingleController::class, 'getPegawaiByDivisi'])
    ->name('api.pegawai.by_divisi');
