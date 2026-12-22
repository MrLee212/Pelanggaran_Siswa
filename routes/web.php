<?php

use App\Http\Controllers\JenisPelanggaranController;
use App\Http\Controllers\PelanggaranController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/siswa');

Route::resource('siswa', SiswaController::class);
Route::resource('jenis-pelanggaran', JenisPelanggaranController::class)
    ->except(['show']);
Route::resource('pelanggaran', PelanggaranController::class)
    ->only(['index', 'create', 'store', 'destroy']);

Route::get('/portal', [PortalController::class, 'index'])->name('portal.index');
Route::get('/portal/{siswa}', [PortalController::class, 'show'])->name('portal.show');