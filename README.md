# Sportly Center

Sistem booking lapangan **futsal** dan **badminton** berbasis web. Pelanggan dapat melihat jadwal dan memesan lapangan **tanpa login**, lalu membayar online (DP atau Lunas) melalui **Midtrans**. Admin mengelola lapangan, reservasi, pembayaran, dan pelanggan, serta mengunduh laporan PDF/Excel.

![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-%5E8.2-777BB4?logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?logo=tailwindcss&logoColor=white)

## Fitur

**Pelanggan (tanpa login)**
- Papan Jadwal dengan status lapangan: tersedia, terisi, nonaktif
- Booking lapangan dengan perhitungan durasi dan total harga otomatis
- Pembayaran online via Midtrans (VA bank, QRIS, e-wallet, kartu kredit)
- Pilihan pembayaran DP 50% atau Lunas
- Halaman konfirmasi dengan kode reservasi dan tombol kontak admin via WhatsApp

**Admin (login)**
- Dashboard ringkasan reservasi hari ini
- Kelola lapangan (tambah, ubah, hapus, aktif/nonaktif)
- Kelola reservasi dan pembayaran dengan filter rentang tanggal
- Pelunasan DP otomatis saat status kehadiran diubah menjadi Hadir
- Cetak struk reservasi
- Laporan PDF dan Excel lengkap dengan rekap penggunaan lapangan, total transaksi, dan pendapatan
- Data pelanggan beserta riwayat reservasinya

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 11, PHP 8.2+ |
| Frontend | Blade, Tailwind CSS, Vite |
| Database | SQLite (default), bisa MySQL/PostgreSQL |
| Pembayaran | Midtrans Snap |
| Laporan | DomPDF, Laravel Excel |

## Instalasi

Prasyarat: PHP 8.2+, Composer, Node.js, dan akun Midtrans Sandbox.

```bash
git clone https://github.com/faridardynugroho-cloud/sportly_center.git
cd sportly_center

composer install
npm install

cp .env.example .env
php artisan key:generate
touch database/database.sqlite

php artisan migrate
php artisan db:seed --class=AdminSeeder

php artisan serve
npm run dev
```

Buka `http://localhost:8000`. Login admin ada di `/admin/login` (akun dibuat oleh `AdminSeeder`).

## Konfigurasi

Tambahkan variabel berikut di file `.env`:

```env
APP_TIMEZONE=Asia/Jakarta

MIDTRANS_SERVER_KEY=your-server-key
MIDTRANS_CLIENT_KEY=your-client-key
MIDTRANS_IS_PRODUCTION=false

WA_ADMIN_NUMBER=6281234567890
```

Untuk menerima notifikasi pembayaran, arahkan *Payment Notification URL* di dashboard Midtrans ke `https://domain-anda.com/midtrans/notification`.

## Struktur Data

`lapangan` ← `reservasi` → `pelanggan`, dan `reservasi` → `pembayaran`.