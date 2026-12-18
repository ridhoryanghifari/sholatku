@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

  <!-- ================= JAM ANALOG + DIGITAL ================= -->
  <div class="flex flex-col items-center justify-center bg-black rounded-xl p-6">

    <!-- Jam Analog -->
    <div class="relative w-72 h-72 rounded-full bg-white shadow-[0_0_25px_rgba(255,255,255,0.25)]">

      <!-- Tick Marks -->
      @for ($i = 0; $i < 60; $i++)
        @php $big = $i % 5 === 0; @endphp
        <div class="absolute inset-0 flex justify-center"
             style="transform: rotate({{ $i * 6 }}deg)">
          <div style="
            width: {{ $big ? '3px' : '2px' }};
            height: {{ $big ? '14px' : '7px' }};
            background: #000;
            margin-top: 6px;
            border-radius: 2px;
          "></div>
        </div>
      @endfor

      <!-- Angka -->
      @php $r = 105; @endphp
      @for ($i=1; $i<=12; $i++)
        @php
          $a = deg2rad($i*30 - 90);
          $x = cos($a) * $r;
          $y = sin($a) * $r;
        @endphp
        <div class="absolute text-black font-bold"
             style="left: calc(50% + {{ $x }}px - 10px);
                    top: calc(50% + {{ $y }}px - 12px);">
          {{ $i }}
        </div>
      @endfor

      <!-- Jarum -->
      <div id="hourHand" class="absolute bg-black rounded"
           style="width:6px;height:65px;left:50%;top:50%;
           transform-origin:50% 100%;
           transform:translate(-50%,-100%)"></div>

      <div id="minuteHand" class="absolute bg-black rounded"
           style="width:4px;height:95px;left:50%;top:50%;
           transform-origin:50% 100%;
           transform:translate(-50%,-100%)"></div>

      <div id="secondHand" class="absolute bg-blue-500 rounded"
           style="width:2px;height:110px;left:50%;top:50%;
           transform-origin:50% 100%;
           transform:translate(-50%,-100%)"></div>

      <!-- Titik Tengah -->
      <div class="absolute w-3 h-3 bg-blue-500 rounded-full left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 z-50"></div>
    </div>

    <!-- Jam Digital -->
    <div id="digitalClock" class="mt-4 text-3xl font-bold tracking-widest text-white"></div>
  </div>

  <!-- ================= JADWAL SHOLAT ================= -->
  <div class="space-y-4">

    <div class="p-4 rounded-xl bg-[#111] text-white border border-gray-800">
      <h2 class="text-2xl font-semibold mb-2">Jadwal Sholat Hari Ini</h2>
      <div id="prayer-cards" class="space-y-2"></div>
    </div>

    <div class="p-4 rounded-xl bg-[#111] text-white border border-gray-800">
      <h2 class="text-2xl font-semibold mb-2">Countdown ke Adzan Berikutnya</h2>
      <div id="next-adzan" class="text-3xl font-bold text-blue-400">—:—:—</div>
    </div>

  </div>

</div>

<audio id="adzanAudio" src="{{ asset('audio/adzan.mp3') }}"></audio>
@endsection

@push('scripts')
<script>
/* ================= JAM ================= */
function updateClock(){
  const n = new Date();
  const h = n.getHours() % 12;
  const m = n.getMinutes();
  const s = n.getSeconds();

  document.getElementById('hourHand').style.transform =
    `translate(-50%,-100%) rotate(${h*30 + m*0.5}deg)`;

  document.getElementById('minuteHand').style.transform =
    `translate(-50%,-100%) rotate(${m*6}deg)`;

  document.getElementById('secondHand').style.transform =
    `translate(-50%,-100%) rotate(${s*6}deg)`;

  document.getElementById('digitalClock').innerText =
    `${String(n.getHours()).padStart(2,'0')}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
}
setInterval(updateClock,1000);
updateClock();

/* ================= SHOLAT ================= */
document.addEventListener('DOMContentLoaded', async () => {
  const audio = document.getElementById('adzanAudio');

  async function getLocation(){
    return new Promise((res,rej)=>
      navigator.geolocation.getCurrentPosition(
        p=>res({lat:p.coords.latitude,lng:p.coords.longitude}),rej));
  }

  async function fetchPrayer(lat,lng){
    const r = await fetch(`https://api.aladhan.com/v1/timings/${Math.floor(Date.now()/1000)}?latitude=${lat}&longitude=${lng}&method=2`);
    return (await r.json()).data.timings;
  }

  function render(s){
    const map={Fajr:'Subuh',Dhuhr:'Dzuhur',Asr:'Ashar',Maghrib:'Maghrib',Isha:'Isya'};
    const c=document.getElementById('prayer-cards');
    c.innerHTML='';
    Object.entries(map).forEach(([k,l])=>{
      c.innerHTML+=`
        <div class="flex justify-between p-3 bg-[#1a1a1a] rounded border border-gray-700">
          <span>${l}</span><b class="text-blue-400">${s[k]}</b>
        </div>`;
    });
  }

  function parse(t){
    const [h,m]=t.split(':'); const d=new Date();
    return new Date(d.getFullYear(),d.getMonth(),d.getDate(),h,m,0);
  }

  function countdown(s){
    const o=['Fajr','Dhuhr','Asr','Maghrib','Isha'];
    let n=new Date(), next;
    for(let k of o){ let t=parse(s[k]); if(t>n){next=t;break;} }
    if(!next){ next=parse(s.Fajr); next.setDate(next.getDate()+1); }

    setInterval(()=>{
      let d=next-new Date();
      if(d<=0){audio.play();return;}
      let h=Math.floor(d/3600000);
      let m=Math.floor(d%3600000/60000);
      let s=Math.floor(d%60000/1000);
      document.getElementById('next-adzan').innerText=
        `${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
    },1000);
  }

  try{
    const p=await getLocation();
    const s=await fetchPrayer(p.lat,p.lng);
    render(s); countdown(s);
  }catch{
    document.getElementById('prayer-cards').innerHTML='<p class="text-red-400">Gagal memuat jadwal</p>';
  }
});
</script>
@endpush
