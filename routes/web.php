<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PcmController;
use App\Http\Controllers\TanahController;
use App\Http\Controllers\GedungController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\StatusTanahController;
use App\Http\Controllers\JenisTanahController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::resource('pcms', PcmController::class);
    Route::resource('tanahs', TanahController::class);
    Route::resource('gedungs', GedungController::class);
    Route::resource('status_tanahs', StatusTanahController::class);
    Route::resource('jenis_tanahs', JenisTanahController::class);
    
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
