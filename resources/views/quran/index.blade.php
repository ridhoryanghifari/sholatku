@extends('layouts.app')

@section('content')
<style>
    .surah-card {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(10px);
        border-radius: 18px;
        padding: 18px 22px;
        margin-bottom: 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: 0.25s;
        cursor: pointer;
    }
    .surah-card:hover {
        background: rgba(255, 255, 255, 0.18);
        transform: translateY(-2px);
    }
    .surah-number {
        background: #1e40af;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        font-weight: bold;
        font-size: 16px;
        margin-right: 12px;
    }
    .surah-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .arabic-name {
        font-size: 24px;
        font-weight: bold;
        font-family: "Amiri", serif;
        text-align: right;
    }

    /* 🔥 Placeholder jadi hitam */
    #searchSurah::placeholder {
        color: #000 !important;
        opacity: 1;
    }
</style>

<h2 class="text-center mb-4 fw-bold">📖 Daftar Surah Al-Qur'an</h2>

<input type="text" class="form-control mb-4" placeholder="🔍 Cari surah..." id="searchSurah">

<div class="row" id="surahContainer">
    @foreach($surahs as $surah)

        @php
            $searchable = strtolower(
                $surah['namaLatin'].' '.
                $surah['arti'].' '.
                $surah['nama'].' '.
                $surah['nomor'].' '.
                $surah['tempatTurun'].' '.
                $surah['jumlahAyat']
            );
        @endphp

        <div class="col-md-4 surah-item" data-search="{{ $searchable }}">
            <a href="{{ route('quran.show', $surah['nomor']) }}" style="text-decoration: none; color: inherit;">
                <div class="surah-card">
                    <div class="surah-left">
                        <div class="surah-number">{{ $surah['nomor'] }}</div>

                        <div>
                            <div class="fw-bold" style="font-size: 18px;">
                                {{ $surah['namaLatin'] }}
                                <small class="text-muted">({{ $surah['arti'] }})</small>
                            </div>
                            <small class="text-muted">
                                {{ $surah['tempatTurun'] }} | {{ $surah['jumlahAyat'] }} Ayat
                            </small>
                        </div>
                    </div>

                    <div class="arabic-name">{{ $surah['nama'] }}</div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<script>
document.getElementById('searchSurah').addEventListener('keyup', function () {
    let keyword = this.value.toLowerCase();
    let items = document.querySelectorAll('.surah-item');

    items.forEach(item => {
        let text = item.getAttribute('data-search');
        item.style.display = text.includes(keyword) ? '' : 'none';
    });
});
</script>

@endsection
