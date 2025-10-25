<?php

use App\Http\Controllers\DosenController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatkulController;

Route::get('/', function () {
    return view('welcome');
});

Route::group(['prefix' => 'mahasiswa'], function () {
    Route::get('/', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
    Route::get('/create', [MahasiswaController::class, 'create'])->name('mahasiswa.create');
    Route::post('/store', [MahasiswaController::class, 'store'])->name('mahasiswa.store');
    Route::get('/edit/{nim}', [MahasiswaController::class, 'edit'])->name('mahasiswa.edit');
    Route::get('/delete/{nim}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.delete');
});

Route::group(['prefix' => 'matkul'], function () {
    Route::get('/', [MatkulController::class, 'index'])->name('matkul.index');
    Route::get('/create', [MatkulController::class, 'create'])->name('matkul.create');
    Route::post('/store', [MatkulController::class, 'store'])->name('matkul.store');
    Route::get('/edit/{kode_mk}/{dosen_id}', [MatkulController::class, 'edit'])->name('matkul.edit');
    Route::get('/delete/{kode_mk}', [MatkulController::class, 'destroy'])->name('matkul.delete');
});

Route::group(['prefix' => 'dosen'], function () {
    Route::get('/', [DosenController::class, 'index'])->name('dosen.index');
    Route::get('/create', [DosenController::class, 'create'])->name('dosen.create');
    Route::post('/store', [DosenController::class, 'store'])->name('dosen.store');
    Route::get('/edit/{id}', [DosenController::class, 'edit'])->name('dosen.edit');
    Route::get('/delete/{id}', [DosenController::class, 'destroy'])->name('dosen.delete');
});
