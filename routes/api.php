<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PrayerTimeApiController;

Route::get('prayertimes/today', [PrayerTimeApiController::class,'today']);
