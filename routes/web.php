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
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    // Routes for AUM to choose PCM (must be outside the check.aum.pcm middleware)
    Route::get('/aum/choose-pcm', [App\Http\Controllers\AumPcmController::class, 'create'])->name('aum.choose-pcm');
    Route::post('/aum/choose-pcm', [App\Http\Controllers\AumPcmController::class, 'store'])->name('aum.store-pcm');

    Route::middleware(['check.aum.pcm'])->group(function () {
        Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::resource('users', UserController::class);
    Route::resource('pcms', PcmController::class);
    Route::resource('aums', \App\Http\Controllers\AumController::class);
    Route::post('/tanahs/{tanah}/validate', [TanahController::class, 'validateData'])->name('tanahs.validate');
    Route::resource('tanahs', TanahController::class);
    
    Route::post('/gedungs/{gedung}/validate', [GedungController::class, 'validateData'])->name('gedungs.validate');
    Route::resource('gedungs', GedungController::class);
    
    Route::resource('status_tanahs', StatusTanahController::class);
    Route::resource('jenis_tanahs', JenisTanahController::class);
    
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    });
});

