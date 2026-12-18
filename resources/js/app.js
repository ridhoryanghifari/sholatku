import './bootstrap';


import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();


// resources/js/app.js


// util untuk fetch Aladhan
async function fetchPrayerTimes(lat, lng){
const res = await fetch(`https://api.aladhan.com/v1/timings/${Math.floor(Date.now()/1000)}?latitude=${lat}&longitude=${lng}&method=2`);
const json = await res.json();
if (json.code === 200) return json.data.timings;
throw new Error('Gagal fetch Aladhan');
}


// play/stop audio
window.playAdzan = function(){
const a = document.getElementById('adzanAudio');
if (!a) return;
a.currentTime = 0; a.play().catch(()=>{});
}
window.stopAdzan = function(){ const a = document.getElementById('adzanAudio'); if (!a) return; a.pause(); a.currentTime = 0; }


// save history to server
async function savePrayerHistory(schedule, locationLabel=''){}