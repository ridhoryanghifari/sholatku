<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class QuranController extends Controller
{
    public function index()
    {
        // Ambil daftar surah dari API
        $response = Http::get('https://equran.id/api/v2/surat');
        $surahs = $response->json()['data'];

        return view('quran.index', compact('surahs'));
    }

    public function show($surah)
    {
        $response = Http::get("https://equran.id/api/v2/surat/{$surah}");
        $surahDetail = $response->json()['data'];

        return view('quran.show', compact('surahDetail'));
    }
}
