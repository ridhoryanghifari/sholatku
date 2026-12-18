<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SholatController extends Controller
{
    /**
     * Menyiapkan semua data dan menampilkan dashboard SholatKu.
     */
    public function index()
    {
        // --- MOCK DATA ---


        $prayerTimes = [
            'fajr' => '05:08',
            'sunrise' => '06:14',
            'dhuhr' => '12:18',
            'asr' => '15:38',
            'maghrib' => '18:15',
            'isha' => '19:26',
        ];

        // 2. Status Sholat Hari Ini (Contoh)
        $prayerStatus = [
            'fajr' => true,
            'dhuhr' => true,
            'asr' => false,
            'maghrib' => false,
            'isha' => false
        ];

        // 3. Lokasi Default
        $currentLocation = [
            'lat' => 5.1803,
            'lng' => 97.1523,
            'name' => 'Lhokseumawe, Aceh'
        ];

        // 4. Riwayat Sholat (untuk Statistik, 5 hari mock data)
        $prayerHistory = [
            ['date' => '2025-10-24', 'status' => ['fajr' => true, 'dhuhr' => true, 'asr' => true, 'maghrib' => true, 'isha' => true], 'completed' => 5, 'total' => 5],
            ['date' => '2025-10-23', 'status' => ['fajr' => true, 'dhuhr' => true, 'asr' => true, 'maghrib' => true, 'isha' => true], 'completed' => 5, 'total' => 5],
            ['date' => '2025-10-22', 'status' => ['fajr' => true, 'dhuhr' => true, 'asr' => true, 'maghrib' => true, 'isha' => false], 'completed' => 4, 'total' => 5],
            ['date' => '2025-10-21', 'status' => ['fajr' => true, 'dhuhr' => true, 'asr' => true, 'maghrib' => true, 'isha' => true], 'completed' => 5, 'total' => 5],
            ['date' => '2025-10-20', 'status' => ['fajr' => true, 'dhuhr' => true, 'asr' => true, 'maghrib' => true, 'isha' => true], 'completed' => 5, 'total' => 5],
        ];

    
        // --- END MOCK DATA ---

        return view('dashboard', [
    'prayerTimes' => $prayerTimes,
    'prayerStatus' => $prayerStatus,
    'currentLocation' => $currentLocation,
    'prayerHistory' => $prayerHistory,
    'quranSurahs' => $quranSurahs,
    'quranContentMock' => $quranContentMock,
]);

    }
}