<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;

Route::get('data_buku', [BukuController::class, 'index'])->name('buku.index');
Route::get('input_buku', [BukuController::class, 'create']);
Route::post('simpan_buku', [BukuController::class, 'store']);
Route::delete('/hapus_buku/{id_buku}', [BukuController::class, 'destroy'])->name('buku.destroy');