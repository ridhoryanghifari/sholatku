@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">

    <!-- Header Surah -->
    <div class="bg-[#0d0d0d] shadow rounded p-6 mb-6 text-white border border-gray-700">
        <h1 class="text-3xl font-bold">
            {{ $surahDetail['namaLatin'] }} ({{ $surahDetail['nama'] }})
        </h1>

        <p class="text-gray-300 mt-2">
            Arti: {{ $surahDetail['arti'] }} <br>
            Jumlah Ayat: {{ $surahDetail['jumlahAyat'] }} <br>
            Tempat Turun: {{ $surahDetail['tempatTurun'] }}
        </p>
    </div>

    <!-- Ayat -->
    <div class="bg-[#0d0d0d] shadow rounded p-6 space-y-6 border border-gray-700 text-white">

        @foreach($surahDetail['ayat'] as $ayat)
            <div class="pb-4 border-b border-gray-700">

                <div class="flex justify-between items-center mb-2">
                    <span class="font-bold text-gray-200">Ayat {{ $ayat['nomorAyat'] }}</span>
                </div>

                <!-- Teks Arab -->
                <div class="text-right text-3xl leading-loose mb-3 font-arabic text-white">
                    {{ $ayat['teksArab'] }}
                </div>

                <!-- Latin -->
                <div class="italic text-gray-400 mb-2">
                    {{ $ayat['teksLatin'] }}
                </div>

                <!-- Terjemahan -->
                <div class="text-gray-300">
                    {{ $ayat['teksIndonesia'] }}
                </div>

                <!-- Audio -->
                @if(isset($ayat['audio']['01']))
                    <audio controls class="mt-3 w-full">
                        <source src="{{ $ayat['audio']['01'] }}" type="audio/mpeg">
                    </audio>
                @endif

            </div>
        @endforeach

    </div>

</div>
@endsection
