<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Sholatku - Mode Gelap</title>
  
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <!-- Fonts (Inter) -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  
  <!-- Load Assets (Vite) -->
  @vite(['resources/css/app.css','resources/js/app.js'])
  
  <!-- Backup Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    /* RESET & BACKGROUND UTAMA */
    html, body {
        height: 100%;
        margin: 0;
        padding: 0;
        font-family: 'Inter', sans-serif;
    }

    body {
        /* 1. WARNA DASAR - Hitam Pekat */
        background-color: #000000 !important;

        /* 2. BACKGROUND IMAGE + OVERLAY GELAP */
        background: 
            /* Lapisan Atas: Gradient Hitam Transparan */
            linear-gradient(135deg, rgba(0, 0, 0, 0.95) 0%, rgba(20, 20, 20, 0.9) 100%),
            /* Lapisan Bawah: Gambar Masjid */
            url('https://images.unsplash.com/photo-1564769625905-50e93615e769?ixlib=rb-4.0.3&auto=format&fit=crop&w=1974&q=80') center center / cover no-repeat fixed !important;

        background-attachment: fixed;
    }

    /* KOTAK KONTEN (Dark Glassmorphism) */
    .content-box {
      background: rgba(20, 20, 20, 0.6); /* Hitam Transparan */
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      margin-top: 2rem;
      border: 1px solid rgba(255, 255, 255, 0.1); /* Border tipis putih */
      color: #f3f4f6; /* Teks putih */
    }

    /* NAVBAR & FOOTER TRANSPARAN GELAP */
    nav {
        background-color: rgba(0, 0, 0, 0.7) !important; /* Navbar Gelap */
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    footer {
        background: transparent !important; 
        text-shadow: 0 2px 4px rgba(0,0,0,0.8);
    }

    /* MENU MOBILE */
    #mobile-menu { transition: all 0.3s ease-in-out; }
  </style>
</head>

<body class="antialiased text-gray-200"> <!-- Default text jadi terang -->

    <!-- WRAPPER UTAMA -->
    <div class="relative min-h-screen flex flex-col">
        
        <!-- Navbar -->
        <nav class="shadow-lg sticky top-0 z-50">
            <div class="container mx-auto px-4 py-3">
                <div class="flex items-center justify-between">
                    <!-- Logo -->
                    <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                        <!-- Icon Gradient tetap biru agar kontras -->
                        <div class="bg-gradient-to-br from-indigo-600 to-blue-700 text-white w-10 h-10 rounded-lg flex items-center justify-center shadow-lg group-hover:scale-105 transition">
                            <i class="fas fa-mosque text-lg"></i>
                        </div>
                        <!-- Text Logo jadi Putih -->
                        <span class="font-bold text-xl text-white tracking-tight">Sholatku</span>
                    </a>
                    
                    <!-- Menu Desktop (Warna Teks & Hover Diubah) -->
                    <div class="hidden md:flex space-x-6 text-sm font-semibold text-gray-400">
                        
                        <a href="{{ route('prayer.index') }}" class="hover:text-white transition {{ request()->routeIs('prayer.*') ? 'text-white font-bold border-b-2 border-indigo-500 pb-1' : '' }}">Jadwal Sholat</a>
                        <a href="{{ route('quran.index') }}" class="hover:text-white transition {{ request()->routeIs('quran.*') ? 'text-white font-bold border-b-2 border-indigo-500 pb-1' : '' }}">Al-Qur’an</a>
                        <a href="{{ route('qibla.index') }}" class="hover:text-white transition {{ request()->routeIs('qibla.*') ? 'text-white font-bold border-b-2 border-indigo-500 pb-1' : '' }}">Kiblat</a>
                        <a href="{{ route('calendar.index') }}" class="hover:text-white transition {{ request()->routeIs('calendar.*') ? 'text-white font-bold border-b-2 border-indigo-500 pb-1' : '' }}">Kalender</a>
                        <a href="{{ route('masjid.index') }}" class="hover:text-white transition {{ request()->routeIs('masjid.*') ? 'text-white font-bold border-b-2 border-indigo-500 pb-1' : '' }}">Masjid</a>
                        <a href="{{ route('profile.index') }}" class="hover:text-white transition {{ request()->routeIs('profile.*') ? 'text-white font-bold border-b-2 border-indigo-500 pb-1' : '' }}">Profil</a>
                    </div>

                    <!-- Tombol Mobile Toggle (Warna Diubah) -->
                    <button id="mobile-menu-btn" class="md:hidden text-gray-300 focus:outline-none p-2 rounded-lg hover:bg-white/10 transition">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>

                <!-- Menu Mobile (Background Gelap) -->
                <div id="mobile-menu" class="hidden md:hidden mt-4 pb-4 border-t border-white/10 pt-4 bg-black/90 backdrop-blur-md rounded-xl p-4 shadow-xl border border-white/5">
                    <div class="flex flex-col space-y-3 font-medium text-gray-300">
                        
                        <a href="{{ route('prayer.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 hover:text-white transition {{ request()->routeIs('prayer.*') ? 'bg-indigo-600/20 text-indigo-300 font-bold border border-indigo-500/30' : '' }}">Jadwal Sholat</a>
                        <a href="{{ route('quran.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 hover:text-white transition {{ request()->routeIs('quran.*') ? 'bg-indigo-600/20 text-indigo-300 font-bold border border-indigo-500/30' : '' }}">Al-Qur’an</a>
                        <a href="{{ route('qibla.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 hover:text-white transition {{ request()->routeIs('qibla.*') ? 'bg-indigo-600/20 text-indigo-300 font-bold border border-indigo-500/30' : '' }}">Arah Kiblat</a>
                        <a href="{{ route('calendar.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 hover:text-white transition {{ request()->routeIs('calendar.*') ? 'bg-indigo-600/20 text-indigo-300 font-bold border border-indigo-500/30' : '' }}">Kalender</a>
                        <a href="{{ route('masjid.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 hover:text-white transition {{ request()->routeIs('masjid.*') ? 'bg-indigo-600/20 text-indigo-300 font-bold border border-indigo-500/30' : '' }}">Masjid Terdekat</a>
                        <a href="{{ route('profile.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 hover:text-white transition {{ request()->routeIs('profile.*') ? 'bg-indigo-600/20 text-indigo-300 font-bold border border-indigo-500/30' : '' }}">Profil</a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="container mx-auto p-4 md:p-6 flex-grow">
            <!-- Konten halaman akan masuk di sini -->
            <div class="content-box">
                @yield('content')
            </div>
        </main>

        <!-- Footer -->
        <footer class="text-gray-400 p-6 text-center mt-auto">
            <p class="text-sm opacity-90 font-light tracking-wide">© {{ date('Y') }} Sholatku App. Dibuat dengan 🤍 untuk umat.</p>
        </footer>
    </div>

    <!-- Script Global -->
    <script>
        window.APP = {
            csrfToken: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        };

        // Script Menu Mobile
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        if(btn && menu) {
            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });
        }
    </script>
    
    @stack('scripts')
</body>
</html>