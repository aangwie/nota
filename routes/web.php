<?php

use App\Http\Controllers\AppSettingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ElectricNoteController;
use App\Http\Controllers\InternetNoteController;
use App\Http\Controllers\NoteSettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/nota-listrik', [ElectricNoteController::class, 'index'])->name('nota.listrik');
    Route::post('/nota-listrik', [ElectricNoteController::class, 'store'])->name('nota.listrik.store');
    Route::put('/nota-listrik/{note}', [ElectricNoteController::class, 'update'])->name('nota.listrik.update');
    Route::delete('/nota-listrik/{note}', [ElectricNoteController::class, 'destroy'])->name('nota.listrik.destroy');
    Route::get('/nota-listrik/{note}/print', [ElectricNoteController::class, 'print'])->name('nota.listrik.print');
    Route::get('/nota-internet', [InternetNoteController::class, 'index'])->name('nota.internet');
    Route::post('/nota-internet', [InternetNoteController::class, 'store'])->name('nota.internet.store');
    Route::put('/nota-internet/{note}', [InternetNoteController::class, 'update'])->name('nota.internet.update');
    Route::delete('/nota-internet/{note}', [InternetNoteController::class, 'destroy'])->name('nota.internet.destroy');
    Route::get('/nota-internet/{note}/print', [InternetNoteController::class, 'print'])->name('nota.internet.print');

    Route::get('/data-pelanggan', [CustomerController::class, 'index'])->name('data.pelanggan');
    Route::post('/data-pelanggan', [CustomerController::class, 'store'])->name('data.pelanggan.store');
    Route::put('/data-pelanggan/{customer}', [CustomerController::class, 'update'])->name('data.pelanggan.update');
    Route::delete('/data-pelanggan/{customer}', [CustomerController::class, 'destroy'])->name('data.pelanggan.destroy');

    Route::get('/pengaturan-nota', [NoteSettingController::class, 'index'])->name('pengaturan.nota');
    Route::put('/pengaturan-nota/perusahaan', [NoteSettingController::class, 'updateCompany'])->name('pengaturan.nota.company');
    Route::put('/pengaturan-nota/biaya-admin-listrik', [NoteSettingController::class, 'updateElectricityAdminFee'])->name('pengaturan.nota.admin-listrik');
    Route::put('/pengaturan-nota/biaya-admin-internet', [NoteSettingController::class, 'updateInternetAdminFee'])->name('pengaturan.nota.admin-internet');

    Route::post('/pengaturan-nota/token', [NoteSettingController::class, 'storeToken'])->name('pengaturan.nota.token.store');
    Route::put('/pengaturan-nota/token/{tokenPrice}', [NoteSettingController::class, 'updateToken'])->name('pengaturan.nota.token.update');
    Route::delete('/pengaturan-nota/token/{tokenPrice}', [NoteSettingController::class, 'destroyToken'])->name('pengaturan.nota.token.destroy');

    Route::post('/pengaturan-nota/paket', [NoteSettingController::class, 'storePackage'])->name('pengaturan.nota.package.store');
    Route::put('/pengaturan-nota/paket/{package}', [NoteSettingController::class, 'updatePackage'])->name('pengaturan.nota.package.update');
    Route::delete('/pengaturan-nota/paket/{package}', [NoteSettingController::class, 'destroyPackage'])->name('pengaturan.nota.package.destroy');

    Route::get('/pengaturan-aplikasi', [AppSettingController::class, 'index'])->name('pengaturan.aplikasi');
    Route::post('/pengaturan-aplikasi/github', [AppSettingController::class, 'updateFromGithub'])->name('pengaturan.aplikasi.github');
    Route::post('/pengaturan-aplikasi/migrate', [AppSettingController::class, 'migrate'])->name('pengaturan.aplikasi.migrate');
    Route::post('/pengaturan-aplikasi/clear-cache', [AppSettingController::class, 'clearCache'])->name('pengaturan.aplikasi.clear-cache');
    Route::post('/pengaturan-aplikasi/storage-link', [AppSettingController::class, 'storageLink'])->name('pengaturan.aplikasi.storage-link');

    Route::get('/pengaturan-user', [UserController::class, 'index'])->name('pengaturan.user');
    Route::put('/pengaturan-user/email', [UserController::class, 'updateEmail'])->name('pengaturan.user.email');
    Route::put('/pengaturan-user/password', [UserController::class, 'updatePassword'])->name('pengaturan.user.password');
});
