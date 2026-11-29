# Bromanto Keuangan — Sistem Manajemen Keuangan Pribadi

Aplikasi web modern untuk mencatat pemasukan & pengeluaran, mengelola rekening, kategori, anggaran, transaksi rutin, serta mendapatkan analisis kesehatan finansial berbasis Hybrid AI.

## Fitur Utama

- **Registrasi & Multi-User** — Pendaftaran akun publik (`/register`), login dengan rate-limiting, dan isolasi data ketat per pengguna
- **Manajemen Transaksi** — Catat, edit, hapus, filter (tanggal, tipe, kategori, pencarian), dan paginasi transaksi
- **Multi-Rekening** — Kelola saldo Cash, Bank, dan E-Wallet dengan pembaruan saldo atomik (`DB::transaction` + `lockForUpdate`)
- **Kategori Khusus** — Buat & kelola kategori berwarna untuk pemasukan/pengeluaran yang terintegrasi dengan transaksi dan anggaran
- **Anggaran (Budget)** — Tetapkan batas pengeluaran bulanan/tahunan per kategori dan pantau progresnya
- **Transaksi Rutin** — Jadwalkan transaksi berulang (harian/mingguan/bulanan/tahunan) yang terhubung ke rekening dan diproses otomatis via `php artisan recurring:process`
- **Hybrid Financial Advisor** — Skor kesehatan finansial multi-faktor (0–100), tren bulan ini vs bulan lalu, burn rate harian, proyeksi saldo akhir bulan, otomatis memakai **Google Gemini 2.5 Flash** jika `GEMINI_API_KEY` diisi atau **Smart Analyzer** lokal jika kosong
- **Export Laporan** — Export laporan bulanan ke **PDF** dan data transaksi ke **CSV** (dengan UTF-8 BOM & proteksi formula injection)
- **Reset Data Fleksibel** — Pilih data yang ingin dibersihkan dengan tombol backup CSV cepat dan konfirmasi ketik `RESET`
- **Tema Light & Dark Mode** — Tampilan Clean Slate + Emerald dengan toggle mode terang/gelap anti-kedip (`localStorage`)

## Tech Stack

- **Backend:** Laravel 12, PHP 8.2+
- **Database:** MySQL (SQLite in-memory untuk testing)
- **Frontend:** Blade, Tailwind CSS, Vite, Chart.js (lazy-loaded), Marked + DOMPurify (lazy-loaded), tanpa Alpine.js
- **AI:** Google Gemini 2.5 Flash API (`GEMINI_MODEL`) + Smart Analyzer lokal
- **PDF:** `barryvdh/laravel-dompdf` v3

## Instalasi Lokal

```bash
git clone <repo-url>
cd sistem-keuangan
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Konfigurasi database di `.env`, lalu jalankan:

```bash
php artisan migrate
npm run build
php artisan serve
```

### AI Advisor (Opsional)

Dapatkan API key gratis di https://aistudio.google.com/apikey, lalu tambahkan ke `.env`:

```env
GEMINI_API_KEY=your_key_here
GEMINI_MODEL=gemini-2.5-flash
```

Jika `GEMINI_API_KEY` dikosongkan, fitur Financial Advisor otomatis berjalan menggunakan **Smart Analyzer** lokal.

## Deploy Produksi

1. Salin `.env.production.example` menjadi `.env` di server, lalu isi `APP_KEY`, `APP_URL`, kredensial database, dan `GEMINI_API_KEY` (opsional). Pastikan `APP_ENV=production`, `APP_DEBUG=false`, dan `SESSION_SECURE_COOKIE=true` (jika memakai HTTPS).
2. Jalankan perintah berikut di server:

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
```

> Catatan: Hasil build frontend (`public/build`) ikut di-commit ke repository sehingga server produksi tidak wajib memasang Node.js. Jika mengubah aset CSS/JS, jalankan `npm run build` sebelum deploy.

3. (Opsional) Pasang cron job Laravel Scheduler agar transaksi rutin diproses otomatis setiap hari:

```cron
* * * * * cd /path/to/sistem-keuangan && php artisan schedule:run >> /dev/null 2>&1
```

## Testing

```bash
php artisan test
```
