@extends('layouts.app')
@section('content')
<div class="min-h-screen text-gray-100 font-sans">
    <div class="max-w-3xl mx-auto py-8 space-y-6">

        <!-- PROFILE HEADER -->
        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/10">
            <div class="flex items-center gap-4">
                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name ?? 'Guest' }}"
                     class="w-20 h-20 rounded-full border-2 border-indigo-500">

                <div class="flex-1">
                    <h2 class="text-2xl font-bold">{{ Auth::user()->name ?? 'Tamu' }}</h2>
                    <p class="text-gray-400 text-sm">{{ Auth::user()->email ?? '' }}</p>

                    @auth
                    <!-- LOGOUT -->
                    <form method="POST" action="{{ route('logout') }}" class="mt-3">
                        @csrf
                        <button class="px-4 py-1.5 text-sm border border-red-400 text-red-400 rounded
                                       hover:bg-red-500 hover:text-white transition">
                            Logout
                        </button>
                    </form>
                    @endauth
                </div>
            </div>
        </div>

        <!-- NOTIFIKASI SHOLAT -->
        <div class="bg-white/10 rounded-2xl p-6 border border-white/10">
            <h3 class="text-lg font-semibold text-indigo-300 mb-4">
                🔔 Notifikasi Waktu Sholat
            </h3>

            <button id="notifBtn"
                class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 rounded text-white">
                Aktifkan Notifikasi
            </button>

            <p id="notifStatus" class="mt-3 text-sm text-gray-400"></p>
        </div>

    </div>
</div>

<script>
let prayerTimes = {};
let fired = {};
let intervalId = null;
let isActive = false;

const btn = document.getElementById('notifBtn');
const statusText = document.getElementById('notifStatus');

btn.addEventListener('click', async () => {
    if (isActive) {
        stopNotification();
        return;
    }

    const permission = await Notification.requestPermission();
    if (permission !== 'granted') {
        alert('❌ Notifikasi ditolak oleh browser');
        return;
    }

    isActive = true;
    btn.innerText = 'Nonaktifkan Notifikasi';
    btn.classList.replace('bg-indigo-600','bg-red-600');
    btn.classList.replace('hover:bg-indigo-700','hover:bg-red-700');

    statusText.innerText = '✅ Notifikasi aktif. Menunggu waktu sholat...';
    startWatcher();
});

function stopNotification() {
    clearInterval(intervalId);
    isActive = false;
    fired = {};

    btn.innerText = 'Aktifkan Notifikasi';
    btn.classList.replace('bg-red-600','bg-indigo-600');
    btn.classList.replace('hover:bg-red-700','hover:bg-indigo-700');

    statusText.innerText = '⛔ Notifikasi dimatikan';
}

// Ambil lokasi
function getLocation() {
    return new Promise((resolve, reject) => {
        navigator.geolocation.getCurrentPosition(
            pos => resolve(pos.coords),
            err => reject(err)
        );
    });
}

// Ambil jadwal sholat (API Aladhan)
async function getPrayerTimes(lat, lng) {
    const res = await fetch(
        `https://api.aladhan.com/v1/timings/${Math.floor(Date.now()/1000)}?latitude=${lat}&longitude=${lng}&method=2`
    );
    const json = await res.json();
    return json.data.timings;
}

// Watcher waktu sholat
async function startWatcher() {
    const loc = await getLocation();
    prayerTimes = await getPrayerTimes(loc.latitude, loc.longitude);

    intervalId = setInterval(() => {
        const now = new Date();
        const time = now.toTimeString().slice(0,5);

        ['Fajr','Dhuhr','Asr','Maghrib','Isha'].forEach(p => {
            if (prayerTimes[p] === time && !fired[p]) {
                new Notification(`🕌 Waktunya Sholat ${p}`, {
                    body: 'Segera tunaikan sholat',
                });
                fired[p] = true;
            }
        });
    }, 1000);
}
</script>
@endsection
