<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil', [PublicController::class, 'profil'])->name('profil');
Route::get('/program', [PublicController::class, 'program'])->name('program');
Route::get('/guru-karyawan', [PublicController::class, 'guruKaryawan'])->name('guru-karyawan');
Route::get('/berita', [PublicController::class, 'beritaIndex'])->name('berita.index');
Route::get('/berita/{slug}', [PublicController::class, 'beritaShow'])->name('berita.show');
Route::get('/galeri', [PublicController::class, 'galeri'])->name('galeri');
Route::get('/ppdb', [PublicController::class, 'ppdb'])->name('ppdb');
Route::post('/ppdb', [PublicController::class, 'ppdbSubmit'])->name('ppdb.submit');
Route::get('/kontak', [PublicController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [PublicController::class, 'kontakSubmit'])->name('kontak.submit');
