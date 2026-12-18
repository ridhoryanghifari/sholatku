<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SholatKu - Jadwal Sholat Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- TAMBAH: Link Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            box-sizing: border-box;
        }

        /* Modifikasi: Warna latar belakang Hitam Elegan */
        .gradient-bg {
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.95) 0%, rgba(20, 20, 20, 0.98) 100%),
                        url("https://images.unsplash.com/photo-1564769625905-50e93615e769?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1974&q=80");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(255,255,255,0.1); /* Glow putih halus */
            border-color: rgba(255,255,255,0.4);
        }

        .pulse-animation {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .fade-in {
            animation: fadeIn 1s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="min-h-screen gradient-bg text-gray-100">
    <nav class="bg-black/30 backdrop-blur-md border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                        <!-- DIUBAH: Icon hitam -->
                        <i class="fas fa-mosque text-xl text-black"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-white tracking-wider">SholatKu</h1>
                </div>
                <div class="flex space-x-4">
                    <a href="#about" class="text-gray-300 hover:text-white px-4 py-2 rounded-lg transition-colors">
                        Tentang
                    </a>
                    <a href="/login" class="bg-white text-black px-6 py-2 rounded-lg font-semibold hover:bg-gray-200 transition-colors">
                        Masuk
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center fade-in">
            <div class="mb-8">
                <div class="inline-block p-4 bg-white/10 border border-white/10 rounded-full mb-6 pulse-animation">
                    <!-- DIUBAH: Icon Putih -->
                    <i class="fas fa-mosque text-6xl text-white"></i>
                </div>
            </div>
            <h1 class="text-5xl md:text-6xl font-bold text-white mb-6">
                Jadwal Sholat
                <span class="block text-gray-400">Digital Terpercaya</span>
            </h1>
            <p class="text-xl text-gray-400 mb-8 max-w-2xl mx-auto">
                Dapatkan jadwal sholat akurat untuk lokasi Anda, pengingat otomatis, dan fitur-fitur islami lainnya dalam satu aplikasi
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/register" class="bg-white text-black px-8 py-4 rounded-xl font-bold text-lg hover:bg-gray-200 transition-colors shadow-lg shadow-white/10 text-center">
                    Mulai Sekarang
                </a>
                <a href="#features" class="border-2 border-white/30 text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-white hover:text-black transition-colors text-center">
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mb-20">
        <div class="bg-black/40 backdrop-blur-md rounded-2xl p-8 border border-white/10">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-white mb-2">Waktu Sholat Hari Ini</h2>
                <!-- LOKASI DIUBAH MENJADI LHOKSEUMAWE -->
                <p class="text-gray-400">Lhokseumawe, Aceh • <span id="currentDate"></span></p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <div class="text-center p-4 bg-white/5 border border-white/5 rounded-xl hover:bg-white/10 transition-colors">
                    <div class="text-gray-400 font-semibold mb-1 text-sm uppercase">Subuh</div>
                    <!-- WAKTU DIUBAH -->
                    <div class="text-white text-xl font-bold">05:08</div>
                </div>
                <div class="text-center p-4 bg-white/5 border border-white/5 rounded-xl hover:bg-white/10 transition-colors">
                    <div class="text-gray-400 font-semibold mb-1 text-sm uppercase">Dzuhur</div>
                    <!-- WAKTU DIUBAH -->
                    <div class="text-white text-xl font-bold">12:18</div>
                </div>
                <div class="text-center p-4 bg-white/5 border border-white/5 rounded-xl hover:bg-white/10 transition-colors">
                    <div class="text-gray-400 font-semibold mb-1 text-sm uppercase">Ashar</div>
                    <!-- WAKTU DIUBAH -->
                    <div class="text-white text-xl font-bold">15:38</div>
                </div>
                <div class="text-center p-4 bg-white rounded-xl transform scale-105 shadow-lg">
                    <div class="text-black font-semibold mb-1 text-sm uppercase">Maghrib</div>
                    <!-- WAKTU DIUBAH -->
                    <div class="text-black text-2xl font-bold">18:15</div>
                </div>
                <div class="text-center p-4 bg-white/5 border border-white/5 rounded-xl hover:bg-white/10 transition-colors col-span-2 md:col-span-1">
                    <div class="text-gray-400 font-semibold mb-1 text-sm uppercase">Isya</div>
                    <!-- WAKTU DIUBAH -->
                    <div class="text-white text-xl font-bold">19:26</div>
                </div>
            </div>
        </div>
    </div>

    <div id="features" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-20">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-white mb-4">Fitur Unggulan</h2>
            <p class="text-xl text-gray-400">Semua yang Anda butuhkan untuk ibadah yang lebih teratur</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-black/40 backdrop-blur-md rounded-2xl p-8 border border-white/10 card-hover">
                <div class="text-5xl mb-4 grayscale">⏰</div>
                <h3 class="text-2xl font-bold text-white mb-4">Pengingat Otomatis</h3>
                <p class="text-gray-400">Notifikasi adzan dan pengingat sholat yang dapat disesuaikan sesuai kebutuhan Anda</p>
            </div>

            <div class="bg-black/40 backdrop-blur-md rounded-2xl p-8 border border-white/10 card-hover">
                <div class="text-5xl mb-4 grayscale">📍</div>
                <h3 class="text-2xl font-bold text-white mb-4">Lokasi Akurat</h3>
                <p class="text-gray-400">Jadwal sholat berdasarkan lokasi GPS Anda dengan perhitungan yang tepat dan terpercaya</p>
            </div>

            <div class="bg-black/40 backdrop-blur-md rounded-2xl p-8 border border-white/10 card-hover">
                <div class="text-5xl mb-4 grayscale">📖</div>
                <h3 class="text-2xl font-bold text-white mb-4">Doa & Dzikir</h3>
                <p class="text-gray-400">Kumpulan doa harian, dzikir setelah sholat, dan bacaan-bacaan islami lainnya</p>
            </div>
        </div>
    </div>

    <div id="about" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mb-20">
        <div class="bg-black/40 backdrop-blur-md rounded-2xl p-12 border border-white/10">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-white mb-4">Tentang SholatKu</h2>
                <p class="text-lg text-gray-400">
                    SholatKu adalah aplikasi jadwal sholat digital yang dirancang khusus untuk membantu umat muslim
                    menjalankan ibadah dengan lebih teratur dan tepat waktu. Dengan teknologi terdepan dan perhitungan
                    yang akurat, kami berkomitmen untuk menjadi pendamping terpercaya dalam perjalanan spiritual Anda.
                </p>
            </div>
            <div class="grid md:grid-cols-2 gap-8 text-center">
                <div>
                    <div class="text-4xl font-bold text-white mb-2">10,000+</div>
                    <div class="text-gray-500 uppercase tracking-widest text-sm">Pengguna Aktif</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-white mb-2">500+</div>
                    <div class="text-gray-500 uppercase tracking-widest text-sm">Kota di Indonesia</div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        <div class="bg-white/5 backdrop-blur-md rounded-2xl p-12 border border-white/10 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">Siap Memulai Ibadah yang Lebih Teratur?</h2>
            <p class="text-xl text-gray-400 mb-8">Bergabunglah dengan ribuan muslim yang sudah merasakan kemudahan SholatKu</p>
            <a href="/register" class="inline-block bg-white text-black px-10 py-4 rounded-xl font-bold text-xl hover:bg-gray-200 transition-colors shadow-lg">
                Daftar Gratis Sekarang
            </a>
        </div>
    </div>

    <footer class="bg-black/50 backdrop-blur-md border-t border-white/10 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center space-x-3 mb-4 md:mb-0">
                    <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center">
                        <!-- DIUBAH: Icon hitam -->
                        <i class="fas fa-mosque text-xl text-black"></i>
                    </div>
                    <span class="text-white font-semibold tracking-wider">SholatKu</span>
                </div>
                <div class="text-gray-500 text-sm">
                    © 2024 SholatKu. Semua hak dilindungi.
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Update current date
        function updateDate() {
            const now = new Date();
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };
            document.getElementById('currentDate').textContent = now.toLocaleDateString('id-ID', options);
        }

        // Initialize
        updateDate();

        // Add smooth scrolling for internal links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add smooth scrolling animation on load
        window.addEventListener('load', function() {
            document.querySelector('.fade-in').style.animation = 'fadeIn 1s ease-in';
        });
    </script>
</body>
</html>