<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\ProyekController;

Route::get('/', fn() => redirect()->route('mahasiswa.index'));

Route::resources([
    'mahasiswa' => MahasiswaController::class,
    'dosen'     => DosenController::class,
    'proyek'    => ProyekController::class,
]);
