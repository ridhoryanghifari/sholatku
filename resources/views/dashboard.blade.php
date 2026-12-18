<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SholatKu: Dashboard</title>
    <!-- Load Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Load Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <!-- Font Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    
    <style>
        /* --- DESAIN ONYX DARK MINIMALIST (Hitam & Emas) --- */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
        
        /* New Pure Black Background */
        body {
            background-color: #000000; /* Onyx Black Base */
            font-family: 'Inter', sans-serif;
            color: white;
            transition: background-color 0.3s;
        }
        .sidebar {
            background: #000000; /* Pure black top bar */
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 2px 10px rgba(0,0,0,0.5); /* Stronger shadow on black background */
        }
        
        /* Premium Card (Dark Charcoal Neumorphism) */
        .glass-morphism { 
            background: #151515; /* Dark Charcoal surface */
            box-shadow: 
                4px 4px 8px #000000, /* Outer deep shadow */
                -4px -4px 8px #202020; /* Outer subtle light shadow */
            border-radius: 16px;
            border: 1px solid #101010;
            transition: all 0.2s ease;
        }
        
        /* Press/Hover Effect (Inverted Shadow) */
        .glass-morphism:hover {
            box-shadow: 
                2px 2px 4px #000000 inset, 
                -2px -2px 4px #202020 inset;
            background: #101010; 
        }

        /* Vibrant Gradient for Text/Accents (Warm Gold/Yellow) */
        .gradient-text {
            /* Warm Gold/Yellow Accent */
            background: linear-gradient(90deg, #FFD700, #FFEA00); 
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        /* Primary Button Gradient (Warm Gold) */
        .bg-gradient-to-br {
            background-image: linear-gradient(to bottom right, #FFD700, #FFA500) !important;
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.4);
            color: #000000 !important; /* Text always black on gold */
        }
        
        /* Active Nav Item */
        .nav-item.active {
            background: rgba(255, 215, 0, 0.1); /* Subtle gold tint */
            border-radius: 8px;
            border: 1px solid #FFD700;
        }

        .qibla-compass {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: #151515;
            box-shadow: 5px 5px 10px #000000, -5px -5px 10px #202020;
            position: relative;
            border: 1px solid #101010;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .compass-needle {
            position: absolute;
            width: 4px;
            height: 100px;
            background: linear-gradient(to top, #FFD700, #FFA500); /* Accent gradient */
            transform-origin: bottom center;
            bottom: 50%;
            border-radius: 2px 2px 0 0;
            transition: transform 0.5s ease-out; 
        }
        .progress-circle { transform: rotate(-90deg); }
        #progressCircle { transition: stroke-dashoffset 0.5s linear; }

        /* Animation Classes */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in-up { animation: fadeInUp 0.5s ease-out forwards; }

        /* Remaining Styles */
        .floating-action {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 50;
        }
        .fab-menu {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-in-out, opacity 0.3s;
            opacity: 0;
        }
        .fab-menu.open { max-height: 200px; opacity: 1; }
        
        .notification-toast {
            background: #151515;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.7);
            border: 1px solid #202020;
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 60;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s, visibility 0.3s;
        }
        .notification-toast.show { opacity: 1; visibility: visible; }
        
        .calendar-day-header {
            color: #FFD700; /* Gold accent */
        }
        .calendar-day.today {
            background: linear-gradient(to right bottom, #FFD700, #FFA500);
            box-shadow: 0 4px 10px rgba(255, 215, 0, 0.4);
            color: #000000; /* Black text on gold background */
        }
        .calendar-day.today .hijri-number {
             color: #000000;
        }

    </style>
</head>
<body>

{{-- Navigasi Atas (Top Bar) --}}
<div class="fixed left-0 top-0 h-auto w-full sidebar z-40">
    <div class="p-3 flex items-center justify-between">
        <div class="flex items-center">
            {{-- Menggunakan gradien emas di logo --}}
            <div class="w-10 h-10 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-lg flex items-center justify-center shadow-2xl mr-2">
                <i class="fas fa-mosque text-xl text-black"></i>
            </div>
            <div>
                <h1 class="text-lg font-bold text-white">SholatKu</h1>
            </div>
        </div>
        
        <nav class="flex items-center space-x-1">
            <div class="nav-item active p-2 px-3 cursor-pointer" onclick="switchView('dashboard')">
                <div class="flex items-center">
                    <i class="fas fa-home text-white mr-2"></i>
                    <span class="text-white font-medium text-sm">Dashboard</span>
                </div>
            </div>
            <div class="nav-item p-2 px-3 cursor-pointer" onclick="switchView('quran')">
                <div class="flex items-center">
                    <i class="fas fa-book-open text-white/70 mr-2"></i>
                    <span class="text-white/70 font-medium text-sm">Al-Qur'an</span>
                </div>
            </div>
            <div class="nav-item p-2 px-3 cursor-pointer" onclick="switchView('statistics')">
                <div class="flex items-center">
                    <i class="fas fa-chart-bar text-white/70 mr-2"></i>
                    <span class="text-white/70 font-medium text-sm">Statistik</span>
                </div>
            </div>
            <div class="nav-item p-2 px-3 cursor-pointer" onclick="switchView('qibla')">
                <div class="flex items-center">
                    <i class="fas fa-compass text-white/70 mr-2"></i>
                    <span class="text-white/70 font-medium text-sm">Arah Kiblat</span>
                </div>
            </div>
            <div class="nav-item p-2 px-3 cursor-pointer" onclick="switchView('calendar')">
                <div class="flex items-center">
                    <i class="fas fa-calendar text-white/70 mr-2"></i>
                    <span class="text-white/70 font-medium text-sm">Kalender</span>
                </div>
            </div>
            <div class="nav-item p-2 px-3 cursor-pointer" onclick="switchView('settings')">
                <div class="flex items-center">
                    <i class="fas fa-cog text-white/70 mr-2"></i>
                    <span class="text-white/70 font-medium text-sm">Pengaturan</span>
                </div>
            </div>
        </nav>
    </div>
</div>

{{-- Main Content Area --}}
<div class="pt-20 min-h-screen">
    <div class="flex items-center justify-between p-8 pb-0">
        <div>
            <h2 class="text-4xl font-bold gradient-text mb-2">Assalamu'alaikum</h2>
            <p class="text-white/80 text-lg" id="currentDateTime"></p>
        </div>
        
        <div class="flex items-center space-x-4">
            {{-- Tombol Notifikasi --}}
            <button class="relative p-3 glass-morphism rounded-xl transition-all" onclick="toggleNotifications()">
                <i class="fas fa-bell text-white"></i>
                {{-- Notif badge tetap merah untuk kontras --}}
                <div class="absolute -top-1 -right-1 w-5 h-5 bg-gradient-to-r from-red-500 to-pink-500 rounded-full flex items-center justify-center">
                    <span class="text-xs text-white font-bold" id="notificationCount">3</span>
                </div>
            </button>
            
            {{-- Tombol Dark Mode (dibiarkan karena tema sudah dark) --}}
            <button class="p-3 glass-morphism rounded-xl transition-all" onclick="toggleDarkMode()">
                <i class="fas fa-sun text-yellow-300" id="darkModeIcon"></i>
            </button>
        </div>
    </div>

    {{-- --- Tampilan Dashboard --- --}}
    <div id="dashboardView" class="p-8">
        {{-- Countdown Timer --}}
        <div class="glass-morphism rounded-3xl p-8 mb-8 fade-in-up">
            <div class="text-center mb-8">
                <h3 class="text-3xl font-bold text-white mb-4">Sholat Berikutnya</h3>
                <div class="flex items-center justify-center mb-6">
                    <div class="relative">
                        <svg class="w-48 h-48 progress-circle">
                            <defs>
                                <linearGradient id="progressGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                    {{-- Warm Gold Accent --}}
                                    <stop offset="0%" style="stop-color:#FFD700;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#FFA500;stop-opacity:1" />
                                </linearGradient>
                            </defs>
                            <circle cx="96" cy="96" r="80" stroke="#101010" stroke-width="8" fill="none"/>
                            <circle cx="96" cy="96" r="80" stroke="url(#progressGradient)" stroke-width="8" fill="none" 
                                    stroke-linecap="round" id="progressCircle" stroke-dasharray="502" stroke-dashoffset="502"/>
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <div class="text-2xl font-bold text-white mb-2" id="nextPrayer">Ashar</div>
                            <div class="text-4xl font-bold gradient-text mb-2" id="countdown">02:45:30</div>
                            <div class="text-white/70 text-sm">tersisa</div>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-center space-x-4">
                    <button id="adzanButton" class="px-6 py-3 bg-gradient-to-br rounded-xl text-black font-semibold transition-all" onclick="toggleAdzan()">
                        <i id="adzanIcon" class="fas fa-play mr-2"></i><span id="adzanText">Putar Adzan</span>
                    </button>
                    <button class="px-6 py-3 glass-morphism rounded-xl text-white transition-all" onclick="setReminder()">
                        <i class="fas fa-bell mr-2 text-yellow-400"></i>Ingatkan Saya
                    </button>
                </div>
            </div>
        </div>

        {{-- Prayer Cards (Dibuat secara dinamis oleh JS) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8" id="prayerCards">
            <!-- Konten diisi oleh JavaScript -->
        </div>

        {{-- Stats and Time Widgets --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="glass-morphism rounded-2xl p-6">
                <h4 class="text-xl font-bold text-white mb-4">Progress Hari Ini</h4>
                <div class="flex items-center justify-center mb-4">
                    <div class="relative w-24 h-24">
                        <svg class="w-24 h-24 progress-circle">
                            <circle cx="48" cy="48" r="40" stroke="#101010" stroke-width="6" fill="none"/>
                            <circle cx="48" cy="48" r="40" stroke="#FFD700" stroke-width="6" fill="none" 
                                    stroke-linecap="round" id="dailyProgressCircle" stroke-dasharray="251" stroke-dashoffset="151"/>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-white font-bold" id="dailyProgressText">2/5</span>
                        </div>
                    </div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-white" id="dailyPercentage">40%</div>
                    <div class="text-white/70 text-sm">Sholat Selesai</div>
                </div>
            </div>
            
            <div class="glass-morphism rounded-2xl p-6">
                <h4 class="text-xl font-bold text-white mb-4">Streak Sholat</h4>
                <div class="text-center">
                    <div class="text-4xl mb-2">🔥</div>
                    <div class="text-3xl font-bold gradient-text mb-2" id="streakDays">7</div>
                    <div class="text-white/70">Hari Berturut-turut</div>
                    <div class="mt-4 text-sm text-yellow-500 font-medium" id="streakStatus">Luar biasa!</div>
                </div>
            </div>
            
            <div class="glass-morphism rounded-2xl p-6">
                <h4 class="text-xl font-bold text-white mb-4">Waktu Sekarang</h4>
                <div class="text-center">
                    <div class="text-3xl font-bold text-white mb-2" id="currentTime"></div>
                    <div class="text-white/70 mb-4" id="currentDate"></div>
                    <div class="text-sm text-white/60">
                        <div id="hijriDate">15 Rajab 1445 H</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Location and Weather --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <div class="glass-morphism rounded-xl p-6">
                <h4 class="text-xl font-bold text-white mb-4">Lokasi</h4>
                <div class="location-status" id="locationStatus">
                    <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                    <span id="locationText">Jakarta, Indonesia</span>
                </div>
                <button class="mt-4 text-white/70 text-sm hover:text-yellow-400 transition-colors" onclick="updateLocation()">
                    <i class="fas fa-sync-alt mr-2"></i>Perbarui Lokasi
                </button>
            </div>
            
            <div class="weather-widget glass-morphism rounded-xl p-6 cursor-pointer" onclick="updateWeather()">
                <h4 class="text-xl font-bold text-white mb-4">Cuaca</h4>
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-white font-semibold" id="temperature">28°C</div>
                        <div class="text-white/70 text-sm" id="weatherDesc">Cerah Berawan</div>
                    </div>
                    <div class="text-3xl text-yellow-300" id="weatherIcon">🌤️</div>
                </div>
            </div>
        </div>
    </div>
    
    {{-- --- Tampilan Al-Qur'an --- --}}
    <div id="quranView" class="p-8 hidden">
        <h3 class="text-3xl font-bold text-white mb-8">Al-Qur'an Digital (Juz 30)</h3>
        
        <div id="surahListView" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            {{-- Surah list akan di-generate oleh JS (renderSurahList()) --}}
        </div>

        <div id="surahDetailView" class="hidden">
            <button class="px-4 py-2 glass-morphism rounded-xl text-white transition-all" onclick="showSurahList()">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Surah
            </button>
            <div class="glass-morphism rounded-3xl p-8 quran-view-card mt-6">
                <div class="text-center border-b border-white/20 pb-4 mb-6">
                    <div class="text-3xl font-bold text-white" id="surahNameTitle"></div>
                    <div class="text-white/70" id="surahMetadata"></div>
                </div>

                <div id="quranContent" class="space-y-8 max-h-[60vh] overflow-y-auto pr-4">
                    <!-- Konten Ayat akan dimuat dari JS setelah memilih Surah -->
                </div>
            </div>
        </div>
    </div>
    
    {{-- --- Tampilan Statistik --- --}}
    <div id="statisticsView" class="p-8 hidden">
        <h3 class="text-3xl font-bold text-white mb-8">Statistik Sholat</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="glass-morphism rounded-2xl p-6">
                <h4 class="text-xl font-bold text-white mb-6">Progress Mingguan</h4>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-white/80">Minggu Ini</span>
                        <span class="text-white font-bold" id="weeklyProgress">28/35</span>
                    </div>
                    <div class="w-full bg-gray-800 rounded-full h-3">
                        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 h-3 rounded-full" style="width: 80%" id="weeklyProgressBar"></div>
                    </div>
                    <div class="text-right text-sm text-white/70" id="weeklyPercentage">80% Complete</div>
                </div>
            </div>
            
            <div class="glass-morphism rounded-2xl p-6">
                <h4 class="text-xl font-bold text-white mb-6">Progress Bulanan</h4>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-white/80">Bulan Ini</span>
                        <span class="text-white font-bold" id="monthlyProgress">112/150</span>
                    </div>
                    <div class="w-full bg-gray-800 rounded-full h-3">
                        <div class="bg-gradient-to-r from-yellow-600 to-yellow-700 h-3 rounded-full" style="width: 75%" id="monthlyProgressBar"></div>
                    </div>
                    <div class="text-right text-sm text-white/70" id="monthlyPercentage">75% Complete</div>
                </div>
            </div>
        </div>
        
        <div class="mt-8">
            <button class="px-6 py-3 glass-morphism rounded-xl text-white transition-all" onclick="exportStats()">
                <i class="fas fa-download mr-2 text-yellow-400"></i>Export Statistik
            </button>
        </div>
    </div>

    {{-- --- Tampilan Arah Kiblat --- --}}
    <div id="qiblaView" class="p-8 hidden">
        <h3 class="text-3xl font-bold text-white mb-8">Arah Kiblat</h3>
        
        <div class="glass-morphism rounded-2xl p-8 text-center">
            <div class="qibla-compass mx-auto mb-6" id="qiblaCompass">
                <div class="compass-needle" id="compassNeedle"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-4xl text-yellow-400">🕋</div>
                </div>
            </div>
            <div class="text-white mb-4">
                <div class="text-2xl font-bold" id="qiblaDirection">295°</div>
                <div class="text-white/70">Arah ke Makkah</div>
            </div>
            <button class="px-6 py-3 glass-morphism rounded-xl text-white transition-all" onclick="calibrateCompass()">
                <i class="fas fa-sync-alt mr-2 text-yellow-400"></i>Kalibrasi Kompas
            </button>
        </div>
    </div>

    {{-- --- Tampilan Kalender --- --}}
    <div id="calendarView" class="p-8 hidden">
        <h3 class="text-3xl font-bold text-white mb-8">Kalender Masehi & Hijriah</h3>
        
        <div class="glass-morphism rounded-2xl p-6">
            <div class="flex justify-between items-center mb-6">
                <button class="p-3 glass-morphism rounded-xl transition-all" onclick="prevMonth()">
                    <i class="fas fa-chevron-left text-white"></i>
                </button>
                <h4 class="text-2xl font-bold text-white" id="calendarMonthYear">Oktober 2025</h4>
                <button class="p-3 glass-morphism rounded-xl transition-all" onclick="nextMonth()">
                    <i class="fas fa-chevron-right text-white"></i>
                </button>
            </div>

            <div class="calendar-grid mb-4">
                <div class="calendar-day-header">Min</div>
                <div class="calendar-day-header">Sen</div>
                <div class="calendar-day-header">Sel</div>
                <div class="calendar-day-header">Rab</div>
                <div class="calendar-day-header">Kam</div>
                <div class="calendar-day-header">Jum</div>
                <div class="calendar-day-header">Sab</div>
            </div>
            
            <div class="calendar-grid" id="calendar-grid">
                <!-- Tanggal akan di-generate oleh JS -->
            </div>
        </div>

        <div class="glass-morphism rounded-2xl p-6 mt-8">
            <h4 class="text-xl font-bold text-white mb-4">Acara Islam Mendatang</h4>
            <div class="space-y-4" id="islamicEvents">
                <!-- Islamic events will be generated by JS -->
            </div>
        </div>
    </div>

    {{-- --- Tampilan Pengaturan --- --}}
    <div id="settingsView" class="p-8 hidden">
        <h3 class="text-3xl font-bold text-white mb-8">Pengaturan</h3>
        
        <div class="glass-morphism rounded-2xl p-6">
            <div class="space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-white font-medium">Notifikasi Suara</div>
                        <div class="text-white/70 text-sm">Putar adzan saat waktu sholat</div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer" id="soundNotif" checked onchange="toggleSetting('sound')">
                        <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-yellow-500"></div>
                    </label>
                </div>
                
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-white font-medium">Getar</div>
                        <div class="text-white/70 text-sm">Getaran saat notifikasi</div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer" id="vibration" checked onchange="toggleSetting('vibration')">
                        <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-yellow-500"></div>
                    </label>
                </div>
                
                <div>
                    <label class="text-white font-medium block mb-2">Pengingat Sebelum Sholat</label>
                    <select class="w-full p-3 glass-morphism rounded-xl text-white bg-transparent border-0" id="reminderTime" onchange="updateReminderTime()">
                        <option value="5">5 menit</option>
                        <option value="10" selected>10 menit</option>
                        <option value="15">15 menit</option>
                        <option value="30">30 menit</option>
                    </select>
                </div>
                
                <div>
                    <label class="text-white font-medium block mb-2">Metode Perhitungan</label>
                    <select class="w-full p-3 glass-morphism rounded-xl text-white bg-transparent border-0" id="calculationMethod" onchange="updateCalculationMethod()">
                        <option value="mwl">Muslim World League</option>
                        <option value="isna">Islamic Society of North America</option>
                        <option value="egypt">Egyptian General Authority</option>
                        <option value="makkah">Umm Al-Qura University</option>
                    </select>
                </div>
            </div>
            
            <div class="mt-8 flex space-x-4">
                <button class="px-6 py-3 glass-morphism rounded-xl text-white transition-all" onclick="saveSettings()">
                    <i class="fas fa-save mr-2 text-yellow-400"></i>Simpan Pengaturan
                </button>
                <button class="px-6 py-3 glass-morphism rounded-xl text-white transition-all" onclick="resetSettings()">
                    <i class="fas fa-undo mr-2 text-yellow-400"></i>Reset Default
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Floating Action Button (FAB) --}}
<div class="floating-action">
    <div class="fab-menu" id="fabMenu">
        <button class="w-12 h-12 glass-morphism rounded-full flex items-center justify-center text-white transition-all" onclick="shareApp()" title="Bagikan App">
            <i class="fas fa-share-alt text-yellow-400"></i>
        </button>
        <button class="w-12 h-12 glass-morphism rounded-full flex items-center justify-center text-white transition-all" onclick="downloadSchedule()" title="Download Jadwal">
            <i class="fas fa-download text-yellow-400"></i>
        </button>
        <button class="w-12 h-12 glass-morphism rounded-full flex items-center justify-center text-white transition-all" onclick="installApp()" title="Install App">
            <i class="fas fa-mobile-alt text-yellow-400"></i>
        </button>
    </div>
    {{-- FAB Button dengan gradien Emas --}}
    <button class="w-14 h-14 bg-gradient-to-br rounded-full flex items-center justify-center text-black shadow-2xl hover:scale-110 transition-all" onclick="toggleFab()">
        <i class="fas fa-plus" id="fabIcon"></i>
    </button>
</div>

{{-- Notification Toast --}}
<div class="notification-toast glass-morphism rounded-xl p-4" id="notificationToast">
    <div class="flex items-center space-x-3">
        {{-- Icon background color diperbarui di JS --}}
        <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center" id="toastIcon">
            <i class="fas fa-check text-white"></i>
        </div>
        <div>
            <div class="text-white font-medium" id="toastTitle">Berhasil!</div>
            <div class="text-white/70 text-sm" id="toastMessage">Pengaturan telah disimpan</div>
        </div>
    </div>
</div>

{{-- Elemen audio untuk Adzan --}}
<audio id="adzanAudio" preload="auto" controls class="hidden">
    <source src="https://www.islamcan.com/audio/adhan/azan1.mp3" type="audio/mpeg">
    Browser kamu tidak mendukung elemen audio.
</audio>

<script>
    // --- Data Mock (Menggantikan Injeksi PHP) ---
    const DATA = {
        prayerTimes: {
            'Fajr': '04:35',
            'Sunrise': '05:50',
            'Dhuhr': '11:58',
            'Asr': '15:20',
            'Maghrib': '17:55',
            'Isha': '19:05',
            'Imsak': '04:25'
        },
        prayerStatus: {
            'Fajr': { status: 'done', type: 'Jamaah' },
            'Dhuhr': { status: 'pending', type: null },
            'Asr': { status: 'pending', type: null },
            'Maghrib': { status: 'pending', type: null },
            'Isha': { status: 'pending', type: null }
        },
        currentLocation: { city: 'Jakarta', country: 'Indonesia' },
        quranSurahs: [
            { id: 114, name_en: 'An-Nas', name_ar: 'الناس', verses: 6 },
            { id: 113, name_en: 'Al-Falaq', name_ar: 'الفلق', verses: 5 },
            { id: 112, name_en: 'Al-Ikhlas', name_ar: 'الإخلاص', verses: 4 }
        ],
        quranContentMock: '<div dir="rtl" class="text-right text-4xl font-serif leading-loose mb-6">قُلْ أَعُوذُ بِرَبِّ النَّاسِ</div><div dir="rtl" class="text-right text-4xl font-serif leading-loose mb-6">مَلِكِ النَّاسِ</div><div dir="rtl" class="text-right text-4xl font-serif leading-loose mb-6">إِلَٰهِ النَّاسِ</div>',
        csrfToken: 'mock_csrf_token_for_demo'
    };
    
    const { prayerTimes, prayerStatus, quranSurahs, quranContentMock } = DATA;

    // --- UTILITIES (DARI sholatku.js) ---
    
    const getNextPrayer = () => {
        const now = new Date();
        const prayers = Object.entries(prayerTimes)
            .filter(([name]) => name !== 'Sunrise' && name !== 'Imsak')
            .map(([name, time]) => {
                const [h, m] = time.split(':').map(Number);
                const prayerDate = new Date();
                prayerDate.setHours(h, m, 0, 0);
                return { name, time, date: prayerDate };
            });

        let nextPrayer = null;
        for (const prayer of prayers) {
            if (prayer.date > now) {
                nextPrayer = prayer;
                break;
            }
        }

        if (!nextPrayer) {
            const fajrTime = prayerTimes['Fajr'];
            const [h, m] = fajrTime.split(':').map(Number);
            const nextDay = new Date(now);
            nextDay.setDate(now.getDate() + 1);
            nextDay.setHours(h, m, 0, 0);
            nextPrayer = { name: 'Fajr', time: fajrTime, date: nextDay };
        }

        return nextPrayer;
    };

    function updateCountdown() {
        const nextPrayer = getNextPrayer();
        if (!nextPrayer) return;

        const now = new Date();
        const diffMs = nextPrayer.date.getTime() - now.getTime();
        
        if (diffMs <= 0) {
            document.getElementById('nextPrayer').innerText = `Sekarang Waktu ${nextPrayer.name}!`;
            document.getElementById('countdown').innerText = '00:00:00';
            document.getElementById('progressCircle').style.strokeDashoffset = 0;
            return;
        }
        
        const seconds = Math.floor((diffMs / 1000) % 60);
        const minutes = Math.floor((diffMs / 1000 / 60) % 60);
        const hours = Math.floor((diffMs / (1000 * 60 * 60)) % 24);

        const countdownStr = [hours, minutes, seconds]
            .map(n => n.toString().padStart(2, '0'))
            .join(':');

        document.getElementById('nextPrayer').innerText = nextPrayer.name;
        document.getElementById('countdown').innerText = countdownStr;

        // Mock progress untuk demo visual
        const progress = Math.min(100, (1 - (diffMs / (3 * 60 * 60 * 1000))) * 100); 
        const circumference = 502;
        const offset = circumference - (progress / 100) * circumference;
        document.getElementById('progressCircle').style.strokeDashoffset = offset;
    }
    
    // Fungsi untuk me-render Prayer Cards (Karena Blade tidak dijalankan)
    function renderPrayerCards() {
        const container = document.getElementById('prayerCards');
        container.innerHTML = ''; // Clear previous content

        const prayers = Object.entries(prayerTimes)
            .filter(([name]) => name !== 'Sunrise' && name !== 'Imsak');

        prayers.forEach(([prayerName, time]) => {
            const statusData = prayerStatus[prayerName] || { status: 'pending', type: null };
            const status = statusData.status;
            // Updated: Use gold/yellow for status icons 
            const iconClass = status === 'done' ? 'fa-check-circle text-yellow-400' : 'fa-hourglass-half text-yellow-600';
            const statusText = status === 'done' ? 'Selesai' : 'Akan Datang';

            const cardHtml = `
                <div class="prayer-card glass-morphism rounded-2xl p-4 text-center cursor-pointer transition-all" 
                     data-prayer="${prayerName.toLowerCase()}" onclick="updatePrayerStatus('${prayerName}')">
                    <div class="text-white text-lg font-semibold">${prayerName}</div>
                    <div class="text-4xl font-extrabold gradient-text">${time}</div>
                    <div class="flex items-center justify-center mt-2">
                        <i class="fas ${iconClass} mr-2" id="icon-${prayerName}"></i>
                        <span class="text-white/80 text-sm capitalize" id="text-${prayerName}">${statusText}</span>
                    </div>
                </div>
            `;
            container.innerHTML += cardHtml;
        });
    }

    // --- INTERACTION & NAVIGATION (DARI sholatku.js) ---
    
    window.switchView = function(viewId) {
        document.querySelectorAll('div[id$="View"]').forEach(el => el.classList.add('hidden'));
        document.getElementById(viewId + 'View').classList.remove('hidden');

        document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active'));
        document.querySelector(`.nav-item[onclick*='${viewId}']`).classList.add('active');
    }

    window.renderSurahList = function() {
        const listContainer = document.getElementById('surahListView');
        listContainer.innerHTML = quranSurahs.map(surah => `
            <div class="glass-morphism p-4 rounded-xl cursor-pointer transition-all"
                 onclick="viewSurahDetail(${surah.id}, '${surah.name_en}', ${surah.verses})">
                <div class="flex justify-between items-center">
                    <div>
                        <div class="text-lg font-bold text-white">${surah.name_en}</div>
                        <div class="text-white/70 text-sm">${surah.verses} Ayat</div>
                    </div>
                    <div class="text-4xl text-right gradient-text" style="font-family: 'Noto Sans CJK JP', serif;">${surah.name_ar}</div>
                </div>
            </div>
        `).join('');
    }

    window.viewSurahDetail = function(id, name, verses) {
        document.getElementById('surahNameTitle').innerText = name;
        document.getElementById('surahMetadata').innerText = `Surah ke-${id} | ${verses} Ayat`;
        document.getElementById('quranContent').innerHTML = quranContentMock;
        
        document.getElementById('surahListView').classList.add('hidden');
        document.getElementById('surahDetailView').classList.remove('hidden');
    }

    window.showSurahList = function() {
        document.getElementById('surahDetailView').classList.add('hidden');
        document.getElementById('surahListView').classList.remove('hidden');
    }
    
    window.toggleFab = function() {
        document.getElementById('fabMenu').classList.toggle('open');
        const icon = document.getElementById('fabIcon');
        if (document.getElementById('fabMenu').classList.contains('open')) {
            icon.classList.remove('fa-plus');
            icon.classList.add('fa-times');
        } else {
            icon.classList.remove('fa-times');
            icon.classList.add('fa-plus');
        }
    }

    window.showToast = function(title, message, isError = false) {
        const toast = document.getElementById('notificationToast');
        document.getElementById('toastTitle').innerText = title;
        document.getElementById('toastMessage').innerText = message;
        const iconContainer = document.getElementById('toastIcon');
        
        // Use updated accent colors for toast
        iconContainer.classList.remove('bg-green-500', 'bg-red-500');
        iconContainer.querySelector('i').className = `fas ${isError ? 'fa-times' : 'fa-check'} text-white`;
        iconContainer.classList.add(isError ? 'bg-red-500' : 'bg-yellow-500');

        toast.classList.add('show');
        setTimeout(() => toast.classList.remove('show'), 3000);
    }
    
    window.toggleAdzan = function() {
        const audio = document.getElementById('adzanAudio');
        const icon = document.getElementById('adzanIcon');
        const text = document.getElementById('adzanText');

        if (audio.paused) {
            audio.play();
            icon.classList.replace('fa-play', 'fa-pause');
            text.innerText = 'Stop Adzan';
            showToast('Adzan', 'Memutar Adzan...', false);
        } else {
            audio.pause();
            audio.currentTime = 0;
            icon.classList.replace('fa-pause', 'fa-play');
            text.innerText = 'Putar Adzan';
        }
    }
    
    window.updatePrayerStatus = function(prayerName) {
        if (prayerStatus[prayerName] && prayerStatus[prayerName].status === 'pending') {
            prayerStatus[prayerName].status = 'done';
            
            const icon = document.getElementById(`icon-${prayerName}`);
            const text = document.getElementById(`text-${prayerName}`);

            if (icon) {
                // Update icon classes for the new theme
                icon.classList.replace('fa-hourglass-half', 'fa-check-circle');
                icon.classList.replace('text-yellow-600', 'text-yellow-400');
            }
            if (text) {
                text.innerText = 'Selesai';
            }
            showToast('Sholat Dicatat!', `Sholat ${prayerName} hari ini berhasil dicatat.`, false);
        } else {
            showToast('Info', `Sholat ${prayerName} sudah selesai dicatat hari ini.`, false);
        }
    }

    window.saveSettings = function() { showToast('Berhasil!', 'Pengaturan telah disimpan', false); }
    window.setReminder = function() { showToast('Pengingat Disimpan!', 'Pengingat untuk sholat berikutnya telah diatur.', false); }
    window.updateLocation = function() { showToast('Lokasi Diperbarui', 'Mengambil waktu sholat berdasarkan lokasi baru.', false); }
    window.updateWeather = function() { showToast('Cuaca Diperbarui', 'Memuat data cuaca terkini.', false); }
    window.toggleNotifications = function() { showToast('Notifikasi', 'Membuka pusat notifikasi.', false); }
    window.toggleDarkMode = function() { showToast('Mode Gelap', 'Mengganti mode tampilan.', false); }
    window.exportStats = function() { showToast('Export Data', 'Mempersiapkan data statistik untuk diunduh.', false); }
    window.calibrateCompass = function() { showToast('Kalibrasi Qiblat', 'Mengaktifkan sensor kompas perangkat.', false); }
    window.shareApp = function() { showToast('Berbagi Aplikasi', 'Link aplikasi disalin ke clipboard.', false); }
    window.downloadSchedule = function() { showToast('Unduh Jadwal', 'Jadwal sholat berhasil diunduh.', false); }
    window.installApp = function() { showToast('Instal Aplikasi', 'Memulai proses instalasi PWA.', false); }
    window.prevMonth = function() { showToast('Kalender', 'Bulan sebelumnya dimuat.', false); }
    window.nextMonth = function() { showToast('Kalender', 'Bulan berikutnya dimuat.', false); }
    window.toggleSetting = function(setting) { console.log(`Setting ${setting} toggled`); }
    window.updateReminderTime = function() { console.log('Reminder time updated'); }
    window.updateCalculationMethod = function() { console.log('Calculation method updated'); }
    window.resetSettings = function() { showToast('Pengaturan', 'Pengaturan dikembalikan ke default.', true); }


    // --- INIT ---
    document.addEventListener('DOMContentLoaded', () => {
        // Panggil fungsi inisialisasi
        renderPrayerCards(); // Render kartu sholat
        updateCountdown();
        renderSurahList();
        
        // Set interval untuk update waktu dan countdown
        setInterval(() => {
            const now = new Date();
            // Update Waktu Lokal
            document.getElementById('currentTime').innerText = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            document.getElementById('currentDate').innerText = now.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
            updateCountdown();
        }, 1000);
    });

</script>
</body>
</html>