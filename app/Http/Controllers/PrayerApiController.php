<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\PrayerTime;

class PrayerApiController extends Controller
{
    public function fetchAndSave(Request $req)
    {
        $lat = $req->input('lat', env('DEFAULT_LAT'));
        $lon = $req->input('lon', env('DEFAULT_LON'));
        $method = $req->input('method', env('DEFAULT_CALCULATION_METHOD'));

        $date = now()->format('d-m-Y');

        $res = Http::get(env('ALADHAN_API_BASE') . "/timings/{$date}", [
            'latitude' => $lat,
            'longitude' => $lon,
            'method' => $method,
        ]);

        if (!$res->successful()) {
            return response()->json(['error' => 'Gagal memanggil Aladhan'], 500);
        }

        $data = $res->json('data.timings');

        $map = [
            'Fajr' => 'fajr',
            'Dhuhr' => 'dhuhr',
            'Asr' => 'asr',
            'Maghrib' => 'maghrib',
            'Isha' => 'isha',
        ];

        $today = now()->toDateString();

        foreach ($map as $apiName => $dbName) {
            $time = $data[$apiName] ?? null;
            if ($time) {
                if (preg_match('/\d{1,2}:\d{2}/', $time, $m)) {
                    $time = $m[0];
                }
                PrayerTime::updateOrCreate(
                    ['name' => $dbName, 'date' => $today],
                    ['label' => ucfirst($dbName), 'time' => $time, 'location' => "{$lat},{$lon}"]
                );
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
