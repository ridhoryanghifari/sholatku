@extends('layouts.app')

@section('content')
<div class="p-6 rounded-xl shadow space-y-4 text-white">
    <h1 class="text-2xl font-bold">Masjid Terdekat</h1>

    <p id="status">Mencari lokasi Anda...</p>

    <button id="btnNearest" 
            class="px-3 py-2 bg-yellow-500 rounded text-black font-semibold hidden">
        📍 Masjid Terdekat
    </button>

    <div id="map" style="height: 450px;" class="rounded-md mt-3"></div>

    <h2 class="text-xl font-semibold mt-4">Daftar Masjid</h2>
    <ul id="result" class="list-disc pl-5 mt-2 space-y-2 text-gray-300"></ul>
</div>

{{-- Leaflet --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

{{-- Routing Machine --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />
<script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>

<script>
let map, routingControl;
let masjidList = [];
let userLat = null;
let userLon = null;

// ================= Haversine: Hitung Jarak =================
function hitungJarak(lat1, lon1, lat2, lon2) {
    let R = 6371; // km
    let dLat = (lat2 - lat1) * Math.PI/180;
    let dLon = (lon2 - lon1) * Math.PI/180;

    let a = 
        Math.sin(dLat/2) * Math.sin(dLat/2) +
        Math.cos(lat1 * Math.PI/180) * Math.cos(lat2 * Math.PI/180) *
        Math.sin(dLon/2) * Math.sin(dLon/2);

    let c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    return R * c; 
}

// ================= Cek Lokasi =================
navigator.geolocation.getCurrentPosition(loadMasjid, () => {
    document.getElementById("status").innerText = "Gagal mengambil lokasi.";
});

// ================= Ambil Masjid (Overpass API) =================
async function loadMasjid(pos) {

    userLat = pos.coords.latitude;
    userLon = pos.coords.longitude;

    map = L.map('map').setView([userLat, userLon], 15);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png')
        .addTo(map);

    L.marker([userLat, userLon]).addTo(map)
        .bindPopup("<b>Lokasi Anda</b>").openPopup();

    let query = `
        [out:json];
        (
          node["amenity"="place_of_worship"]["religion"="muslim"](around:2500, ${userLat}, ${userLon});
          way["amenity"="place_of_worship"]["religion"="muslim"](around:2500, ${userLat}, ${userLon});
          relation["amenity"="place_of_worship"]["religion"="muslim"](around:2500, ${userLat}, ${userLon});
        );
        out center;
    `;

    let url = "https://overpass-api.de/api/interpreter?data=" + encodeURIComponent(query);
    let res = await fetch(url);
    let json = await res.json();

    let list = document.getElementById("result");
    list.innerHTML = "";

    json.elements.forEach(m => {
        let name = m.tags.name || "Masjid tanpa nama";
        let lat = m.lat || m.center?.lat;
        let lon = m.lon || m.center?.lon;

        let jarak = hitungJarak(userLat, userLon, lat, lon); // km

        masjidList.push({
            name, lat, lon, jarak
        });
    });

    // Sort berdasarkan jarak
    masjidList.sort((a,b)=> a.jarak - b.jarak);

    document.getElementById("btnNearest").classList.remove("hidden");

    // Render ke Map & List
    renderMasjid();
}

// ================= Render Masjid =================
function renderMasjid() {

    let list = document.getElementById("result");
    list.innerHTML = "";

    masjidList.forEach(m => {

        // Marker
        L.marker([m.lat, m.lon]).addTo(map)
            .bindPopup(`
                <b>${m.name}</b><br>
                Jarak: ${m.jarak.toFixed(2)} km<br><br>

                <button onclick="buatRute(${userLat}, ${userLon}, ${m.lat}, ${m.lon})"
                        class='mt-2 px-2 py-1 bg-blue-600 text-white rounded'>
                    Buat Rute
                </button>
                <br>
                <a href="https://www.google.com/maps/dir/${userLat},${userLon}/${m.lat},${m.lon}"
                   target="_blank" class="text-yellow-300 underline">
                    Buka di Google Maps
                </a>
            `);

        list.innerHTML += `
            <li>
                ${m.name} — <span class="text-green-300">${m.jarak.toFixed(2)} km</span>
                <button onclick="buatRute(${userLat}, ${userLon}, ${m.lat}, ${m.lon})"
                        class="ml-2 px-2 py-1 bg-green-600 text-white text-sm rounded">
                    Rute
                </button>
            </li>
        `;
    });
}

// ================= Tombol Masjid Terdekat =================
document.getElementById("btnNearest").addEventListener("click", () => {
    let nearest = masjidList[0]; // paling dekat
    map.setView([nearest.lat, nearest.lon], 18);

    L.popup()
        .setLatLng([nearest.lat, nearest.lon])
        .setContent(`<b>${nearest.name}</b><br>Jarak: ${nearest.jarak.toFixed(2)} km`)
        .openOn(map);
});

// ================= Buat Rute =================
function buatRute(lat1, lon1, lat2, lon2) {

    if (routingControl) {
        map.removeControl(routingControl);
    }

    routingControl = L.Routing.control({
        waypoints: [
            L.latLng(lat1, lon1),
            L.latLng(lat2, lon2)
        ],
        routeWhileDragging: false,
        lineOptions: {
            styles: [{ color: '#1e90ff', weight: 5 }]
        }
    }).addTo(map);

    map.setView([lat2, lon2], 15);
}
</script>

@endsection
