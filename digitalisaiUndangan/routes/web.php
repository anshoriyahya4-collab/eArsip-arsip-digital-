<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\PasswordController;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/surat-search', [SuratController::class, 'search'])->name('surat.search');
    Route::get('/surat/export', [SuratController::class, 'export'])->name('surat.export');
    Route::get('/surat/{surat}/file', [SuratController::class, 'file'])->name('surat.file');
    Route::resource('surat', SuratController::class);
    
    Route::get('/password', [PasswordController::class, 'showChangeForm'])->name('password.change');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
});
