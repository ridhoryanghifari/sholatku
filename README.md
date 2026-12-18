# Sholatku

**Sholatku** adalah aplikasi web ibadah harian berbasis **Laravel 12** dan **Tailwind CSS** untuk membantu muslim memantau jadwal sholat, membaca Al-Qur'an, mencari arah kiblat, melihat kalender Hijriah, serta menemukan masjid terdekat.

## Fitur Utama

- **Jadwal Sholat & Riwayat** (`/prayer`, `/home`, `/dashboard`): Menampilkan jadwal waktu sholat serta menyimpan riwayat sholat (`POST /prayer/history`) dan menyediakan endpoint `GET /api/prayertimes/today`.
- **Al-Qur'an Digital** (`/quran`, `/quran/{surah}`): Daftar surah dan detail ayat Al-Qur'an menggunakan API [eQuran.id v2](https://equran.id/api/v2/surat).
- **Arah Kiblat** (`/qibla`): Penunjuk arah kiblat berbasis kompas.
- **Kalender Hijriah** (`/calendar`): Kalender Masehi–Hijriah menggunakan API [Aladhan](https://api.aladhan.com).
- **Masjid Terdekat** (`/masjid-terdekat`): Halaman pencarian informasi masjid terdekat.
- **Pengaturan Profil & Adzan** (`/profile`): Pengaturan lokasi, audio & volume adzan, notifikasi, tema (`auto` / `dark` / `light`), metode perhitungan waktu sholat, madzhab (`syafii` / `hanafi`), serta bahasa (`id` / `en` / `ar`).
- **Autentikasi Pengguna**: Registrasi, login, reset password, dan pengelolaan akun menggunakan Laravel Breeze.

## Teknologi yang Digunakan

- **Backend**: PHP ^8.2, Laravel ^12.0, Laravel Breeze
- **Frontend**: Blade, Tailwind CSS, Flowbite, Alpine.js, Vite
- **Database**: SQLite (default pada `.env.example`, dapat disesuaikan ke MySQL/PostgreSQL melalui `.env`)

## Instalasi Lokal

1. **Clone repositori**
   ```bash
   git clone https://github.com/ridhoryanghifari/sholatku.git
   cd sholatku
   ```

2. **Install dependensi PHP & Node.js**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database di file `.env` jika tidak menggunakan SQLite.

4. **Jalankan migrasi database**
   ```bash
   php artisan migrate
   ```

5. **Build aset & jalankan server lokal**
   ```bash
   npm run build
   php artisan serve
   ```
   Atau gunakan mode development sekaligus dengan:
   ```bash
   composer run dev
   ```

## Lisensi

Proyek ini dirilis di bawah lisensi [MIT](https://opensource.org/licenses/MIT).
