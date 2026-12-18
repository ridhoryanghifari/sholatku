<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PrayerHistory;

class PrayerTimeController extends Controller
{
    public function index()
    {
        return view('prayer.index');
    }

    public function storeHistory(Request $request)
    {
        $data = $request->validate([
            'fajr_time'     => 'nullable|string',
            'dhuhr_time'    => 'nullable|string',
            'asr_time'      => 'nullable|string',
            'maghrib_time'  => 'nullable|string',
            'isha_time'     => 'nullable|string',
            'location'      => 'nullable|string',
            'recorded_at'   => 'nullable|date'
        ]);

        $history = PrayerHistory::create([
            'fajr_time'     => $data['fajr_time'] ?? null,
            'dhuhr_time'    => $data['dhuhr_time'] ?? null,
            'asr_time'      => $data['asr_time'] ?? null,
            'maghrib_time'  => $data['maghrib_time'] ?? null,
            'isha_time'     => $data['isha_time'] ?? null,
            'location'      => $data['location'] ?? null,
            'recorded_at'   => $data['recorded_at'] ?? now(),
        ]);

        return response()->json([
            'success' => true,
            'data'    => $history
        ], 201);
    }
}
