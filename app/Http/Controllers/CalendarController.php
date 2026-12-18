<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class CalendarController extends Controller
{
    public function index()
    {
        // Fetch API Kalender
        $response = Http::get('https://api.aladhan.com/v1/gToHCalendar/1/2025');

        $calendar = $response->json()['data'] ?? [];

        // kirim variable ke blade
        return view('calendar.index', compact('calendar'));
    }
}
