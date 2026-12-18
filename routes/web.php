<?php

use App\Http\Controllers\PrayerTimeController;
use App\Http\Controllers\QuranController;
use App\Http\Controllers\QiblaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\MasjidController;
use App\Http\Controllers\HomeController;


// HALAMAN PERTAMA (WELCOME)
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// HALAMAN SETELAH LOGIN
Route::get('/home', [HomeController::class, 'index'])
    ->middleware('auth')
    ->name('home');

// dashboard alias (optional)
Route::get('/dashboard', [PrayerTimeController::class,'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::get('/prayer', [PrayerTimeController::class,'index'])->name('prayer.index');

Route::post('/prayer/history', [PrayerTimeController::class,'storeHistory'])->name('prayer.history.store');
Route::get('/quran', [QuranController::class,'index'])->name('quran.index');
Route::get('/quran/{surah}', [QuranController::class,'show'])->name('quran.show');
Route::get('/qibla', [QiblaController::class,'index'])->name('qibla.index');
Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
Route::get('/profile', [ProfileController::class,'index'])->name('profile.index');
Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::get('/masjid-terdekat', [MasjidController::class, 'index'])->name('masjid.index');

require __DIR__.'/auth.php';
