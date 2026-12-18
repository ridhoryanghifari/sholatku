@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-10 px-4">

    <h1 class="text-4xl font-bold mb-6 text-white">Kalender Masehi & Hijriah</h1>

    <div class="rounded-2xl p-6 bg-[#0d0d0d] shadow-md border border-gray-800">

        <!-- Header Kalender -->
        <div class="flex items-center justify-between mb-4">
            <div class="flex gap-2">
                <button onclick="prevMonth()" class="nav-btn">&lt;</button>
                <button onclick="nextMonth()" class="nav-btn">&gt;</button>
            </div>
            <div id="calendarMonthYear" class="text-2xl font-semibold text-white"></div>
        </div>

        <!-- Nama Hari -->
        <div class="grid grid-cols-7 text-center font-semibold text-gray-400 mb-2">
            <div>Min</div>
            <div>Sen</div>
            <div>Sel</div>
            <div>Rab</div>
            <div>Kam</div>
            <div>Jum</div>
            <div>Sab</div>
        </div>

        <!-- Grid Kalender -->
        <div id="calendar-grid" class="grid grid-cols-7 gap-1"></div>
    </div>
</div>


<style>
    .calendar-day {
        min-height: 90px;
        padding: 8px;
        border-radius: 14px;
        background: #111111;
        border: 1px solid #333;
        display: flex;
        flex-direction: column;
        transition: 0.2s;
        color: white;
    }

    .calendar-day:hover {
        background: #1a1a1a;
        transform: scale(1.02);
    }

    .calendar-day.today {
        border: 2px solid #2563eb !important;
        background: #1e293b;
    }

    .calendar-day.other-month {
        opacity: 0.25;
    }

    .date-number {
        font-size: 20px;
        font-weight: 700;
        color: white;
    }

    .hijri-date {
        font-size: 12px;
        margin-top: auto;
        color: #94a3b8;
    }

    .nav-btn {
        padding: 6px 14px;
        background: #1e293b;
        color: white;
        border-radius: 10px;
        font-size: 18px;
        cursor: pointer;
        border: 1px solid #334155;
    }

    .nav-btn:hover {
        background: #334155;
    }
</style>


<script>
let currentCalendarView = new Date(); // ← otomatis hari ini

// ======================= Hijriah Mock =======================
function getMockHijri(date) {
    const year = date.getFullYear();
    const month = date.getMonth();
    const day = date.getDate();

    // mock sederhana, aman untuk lintas tahun
    return `${day} H`;
}

// ======================= Kalender =======================
function updateCalendar(year, month) {
    const grid = document.getElementById('calendar-grid');
    const header = document.getElementById('calendarMonthYear');
    grid.innerHTML = '';

    const today = new Date();
    today.setHours(0,0,0,0);

    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);
    const lastPrev = new Date(year, month, 0);

    const start = firstDay.getDay();
    header.textContent = firstDay.toLocaleDateString("id-ID", {
        month: "long",
        year: "numeric"
    });

    // Bulan sebelumnya
    for (let i = 0; i < start; i++) {
        const day = lastPrev.getDate() - (start - i - 1);
        grid.innerHTML += `
            <div class="calendar-day other-month">
                <div class="date-number">${day}</div>
                <div class="hijri-date"></div>
            </div>`;
    }

    // Bulan aktif
    for (let d = 1; d <= lastDay.getDate(); d++) {
        const date = new Date(year, month, d);
        let cls = "calendar-day";
        if (date.toDateString() === today.toDateString()) cls += " today";

        grid.innerHTML += `
            <div class="${cls}">
                <div class="date-number">${d}</div>
                <div class="hijri-date">${getMockHijri(date)}</div>
            </div>`;
    }
}

// Navigasi
function prevMonth() {
    currentCalendarView.setMonth(currentCalendarView.getMonth() - 1);
    updateCalendar(
        currentCalendarView.getFullYear(),
        currentCalendarView.getMonth()
    );
}

function nextMonth() {
    currentCalendarView.setMonth(currentCalendarView.getMonth() + 1);
    updateCalendar(
        currentCalendarView.getFullYear(),
        currentCalendarView.getMonth()
    );
}

// INIT → otomatis bulan sekarang (Desember & seterusnya)
updateCalendar(
    currentCalendarView.getFullYear(),
    currentCalendarView.getMonth()
);
</script>

</script>
@endsection
