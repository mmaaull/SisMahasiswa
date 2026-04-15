<?php

use App\Http\Controllers\MahasiswaWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('mahasiswa.index'));

Route::resource('mahasiswa', MahasiswaWebController::class)->except(['index', 'store', 'show', 'edit', 'update', 'destroy']);

Route::get('/mahasiswa', [MahasiswaWebController::class, 'index'])->name('mahasiswa.index');
Route::get('/mahasiswa/create', [MahasiswaWebController::class, 'create'])->name('mahasiswa.create');
Route::post('/mahasiswa', [MahasiswaWebController::class, 'store'])->name('mahasiswa.store');
Route::get('/mahasiswa/{nim}', [MahasiswaWebController::class, 'show'])->name('mahasiswa.show');
Route::get('/mahasiswa/{nim}/edit', [MahasiswaWebController::class, 'edit'])->name('mahasiswa.edit');
Route::put('/mahasiswa/{nim}', [MahasiswaWebController::class, 'update'])->name('mahasiswa.update');
Route::delete('/mahasiswa/{nim}', [MahasiswaWebController::class, 'destroy'])->name('mahasiswa.destroy');