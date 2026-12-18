@extends('layouts.app')

@section('content')
<div class="bg-black p-6 rounded-xl shadow space-y-4 text-white">

    <h2 class="text-2xl font-semibold mb-3 text-center">🧭 Kompas Kiblat</h2>

    <div id="compass" class="mx-auto w-56 h-56 relative select-none">
        <img id="compassImg" src="/images/compass.svg" class="w-full opacity-90" />

        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
            <img id="needleImg" src="/images/needle.svg"
                 class="w-40 transform transition-all duration-300" />
        </div>
    </div>

    <div class="text-center mt-4">
        <button id="getDirBtn"
                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded text-white">
            Tentukan Arah Kiblat
        </button>

        <div id="qiblaDeg" class="mt-3 text-gray-300 text-sm"></div>
    </div>

</div>

<script>
document.getElementById("getDirBtn").addEventListener("click", () => {
    if (!navigator.geolocation) {
        alert("Browser tidak mendukung GPS");
        return;
    }

    navigator.geolocation.getCurrentPosition((pos) => {
        let lat = pos.coords.latitude;
        let lon = pos.coords.longitude;

        // Hitung arah kiblat (Ka'bah = 21.4225, 39.8262)
        const kabahLat = 21.4225 * Math.PI/180;
        const kabahLon = 39.8262 * Math.PI/180;
        const userLat = lat * Math.PI/180;
        const userLon = lon * Math.PI/180;

        let bearing = Math.atan2(
            Math.sin(kabahLon - userLon),
            Math.cos(userLat) * Math.tan(kabahLat) - Math.sin(userLat) * Math.cos(kabahLon - userLon)
        );

        bearing = (bearing * 180/Math.PI + 360) % 360;

        document.getElementById("qiblaDeg").innerHTML =
            "Arah Kiblat: <b>" + bearing.toFixed(1) + "°</b>";

        // Putar jarum
        document.getElementById("needleImg").style.transform =
            "rotate(" + bearing + "deg)";

    }, () => {
        alert("Gagal mengambil lokasi.");
    });
});
</script>

@endsection
