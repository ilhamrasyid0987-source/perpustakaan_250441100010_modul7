<?php

use App\Http\Controllers\Api\BukuController;
use Illuminate\Support\Facades\Route;

Route::get('/rekap/buku-per-kategori', [BukuController::class, 'rekapBukuPerKategori']);
Route::get('/rekap/pemminjaman-per-buku', [BukuController::class, 'rekapPeminjamanPerBuku']);

Route::apiResource('buku', BukuController::class)->names('api.buku');
