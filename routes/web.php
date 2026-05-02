<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\JenisController;
use App\Http\Controllers\BannerController;

Route::get('/', [BerandaController::class, 'index'])->name('beranda.index');

Route::redirect('/login', '/karyakitaadmin');
Route::post('/login', function () {
    return redirect()->route('admin.login');
});
Route::redirect('/admin/login', '/karyakitaadmin');
Route::post('/admin/login', function () {
    return redirect()->route('admin.login');
});
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);
Route::get('/karyakitaadmin', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/karyakitaadmin', [AuthController::class, 'login'])->name('admin.login.submit');
Route::get('/karyakitaadmin/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/karyakitaadmin/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
Route::resource('admin', AdminController::class)->except(['show']);
Route::resource('produk', ProdukController::class);
Route::resource('jenis', JenisController::class)->except(['show']);
Route::resource('banner', BannerController::class)->except(['show']);
