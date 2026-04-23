<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Pegawaicontroller;
use App\Http\Controllers\Pagescontroller;

Route::get('/', [Pagescontroller::class, 'home']);
Route::get('/about', [Pagescontroller::class, 'about']);

// Route untuk halaman daftar pegawai
Route::get('/pegawai', [Pegawaicontroller::class, 'index']);

// Route untuk halaman tambah pegawai
Route::get('/pegawai/create', [Pegawaicontroller::class, 'create']);
Route::post('/pegawai', [Pegawaicontroller::class, 'store']);
Route::delete('/pegawai/{id}', [Pegawaicontroller::class, 'destroy']);
Route::get('/pegawai/{id}/edit', [Pegawaicontroller::class, 'edit']);
route::put('/pegawai/{id}', [Pegawaicontroller::class, 'update']);