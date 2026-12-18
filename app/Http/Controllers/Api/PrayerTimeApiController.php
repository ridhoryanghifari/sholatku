<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PrayerTime;

class PrayerTimeApiController extends Controller
{
    public function today()
    {
        $today = now()->toDateString();
        $times = PrayerTime::where('date', $today)->orderBy('time')->get();
        return response()->json($times);
    }
}
