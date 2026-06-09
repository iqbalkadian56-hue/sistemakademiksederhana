<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;

Route::get('/mahasiswa/export-csv',   [MahasiswaController::class, 'exportCsv'])->name('mahasiswa.exportCsv');
Route::get('/mahasiswa/export-pdf',   [MahasiswaController::class, 'exportPdf'])->name('mahasiswa.exportPdf');
Route::get('/mahasiswa/export-excel', [MahasiswaController::class, 'exportExcel'])->name('mahasiswa.exportExcel');

Route::resource('matakuliah', MatakuliahController::class);
Route::resource('mahasiswa', MahasiswaController::class);
Route::resource('jurusan', JurusanController::class);

Route::redirect('/', '/mahasiswa');