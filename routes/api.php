<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MahasiswaController;

Route::name('api.')->group(function () {
    Route::apiResource('mahasiswa', MahasiswaController::class);
});