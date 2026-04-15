<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::prefix('mahasiswa')->group(function () {
    Route::get('/', [MahasiswaController::class, 'index']);       // GET semua + filter
    Route::post('/', [MahasiswaController::class, 'store']);      // POST tambah
    Route::get('/{nim}', [MahasiswaController::class, 'show']);   // GET by NIM
    Route::put('/{nim}', [MahasiswaController::class, 'update']); // PUT update
    Route::delete('/{nim}', [MahasiswaController::class, 'destroy']); // DELETE
});
