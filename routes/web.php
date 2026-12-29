<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IlanController;
use App\Http\Controllers\IsverenController;
use Illuminate\Support\Facades\Route;

// Herkese Açık Rotalar
Route::get('/', [IlanController::class, 'index'])->name('ilanlar.index');

// Giriş / Kayıt Rotaları
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Giriş Yapmış Kullanıcı, İşveren & Admin Rotaları
Route::middleware('auth')->group(function () {
    Route::post('/ilanlar/{ilan}/basvur', [IlanController::class, 'basvur'])->name('ilanlar.basvur');
    Route::get('/basvurularim', [IlanController::class, 'basvurularim'])->name('ilanlar.basvurularim');

    Route::middleware('admin')->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});
    Route::get('/isveren', [IsverenController::class, 'dashboard'])->name('isveren.dashboard');
    Route::patch('/isveren/basvuru/{basvuru}/durum', [IsverenController::class, 'durumGuncelle'])->name('isveren.basvuru.durum');

    // Sabit rota (/ilanlar/yeni) dinamik rotadan ({ilan}) ÖNCE olmalı
    Route::get('/ilanlar/yeni', [IlanController::class, 'create'])->name('ilanlar.create');
    Route::post('/ilanlar', [IlanController::class, 'store'])->name('ilanlar.store');
    Route::get('/ilanlar/{ilan}/duzenle', [IlanController::class, 'edit'])->name('ilanlar.edit');
    Route::put('/ilanlar/{ilan}', [IlanController::class, 'update'])->name('ilanlar.update');
    Route::delete('/ilanlar/{ilan}', [IlanController::class, 'destroy'])->name('ilanlar.destroy');
});

// İlan Detay (Dinamik rota her zaman EN ALTTA olmalı)
Route::get('/ilanlar/{ilan}', [IlanController::class, 'show'])->name('ilanlar.show');