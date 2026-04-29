<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\DisposisiController;
use App\Http\Controllers\LoginController;


// LOGIN (tidak pakai auth)
Route::get('/login',[LoginController::class,'showLogin'])->name('login');
Route::post('/login',[LoginController::class,'login']);
Route::get('/logout',[LoginController::class,'logout']);


// SEMUA HARUS LOGIN
Route::middleware(['auth'])->group(function(){

    Route::get('/', [DashboardController::class,'index']);

    Route::resource('surat-masuk', SuratMasukController::class);
    Route::resource('surat-keluar', SuratKeluarController::class);

    Route::get('disposisi', [DisposisiController::class,'index']);
    Route::get('disposisi/create/{id}', [DisposisiController::class,'create']);
    Route::post('disposisi', [DisposisiController::class,'store']);

    Route::get('/lihat-surat/{id}', [SuratMasukController::class,'lihat']);
Route::get('/download-surat/{id}', [SuratMasukController::class,'download']);
});