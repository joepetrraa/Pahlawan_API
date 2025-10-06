<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PahlawanController;

Route::get('/', function () {
    return view('pahlawan');
});

Route::get('/pahlawan', [PahlawanController::class, 'index'])->name('pahlawan.index');
Route::get('/pahlawan/cari', [PahlawanController::class, 'cari'])->name('pahlawan.cari');
