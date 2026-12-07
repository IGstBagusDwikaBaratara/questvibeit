# QuestVibeIT

Sistem pengelolaan tiket kendala IT untuk staf IT hotel. Staf mencatat kendala, memantau statusnya, melihat laporan, dan mengunduhnya sebagai PDF atau CSV.

## Teknologi

- Laravel 13 dan MariaDB (Laragon)
- Vite 8, CSS biasa (tanpa Tailwind di halaman aplikasi)
- React, hanya untuk diagram di halaman Laporan
- barryvdh/laravel-dompdf untuk PDF

## Fitur

- **Akun:** login, registrasi, profil (foto, nama, divisi), ganti password
- **Dashboard:** kartu ringkasan, grafik tiket per bulan (Jan–Des tahun berjalan), 5 tiket terbaru
- **Data Tiket:** kelola nama tiket, lalu tambah, edit, dan hapus tiket (area, kategori bertingkat, kendala, gambar opsional, status Dalam Proses atau Selesai)
- **Laporan:** pilih periode, kartu angka, diagram batang dan lingkaran, unduh PDF dan CSV
- **Notifikasi:** daftar notifikasi dengan penanda belum dibaca
- **Kelola Akun (khusus admin):** ubah peran (Admin atau Staf), edit akun, hapus akun Staf
- **Petunjuk:** panduan penggunaan di dalam aplikasi

## Kebutuhan

- Laragon (PHP, MariaDB, Composer)
- Ekstensi PHP **GD** aktif (untuk gambar di PDF)
- Node.js 20.19+ atau 22.12+

## Instalasi

```bash
composer install
npm install
copy .env.example .env
php artisan key:generate
```

Buat database kosong (misalnya `kendala_it_hotel`) di phpMyAdmin atau HeidiSQL, lalu ubah `.env`:

```env
APP_NAME=APP_NAME=QuestVibeIT
APP_URL=http://questvibeit.test

DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kendala_it_hotel
DB_USERNAME=root
DB_PASSWORD=
```

Lanjutkan:

```bash
php artisan migrate
php artisan storage:link
npm run dev
```

Buka `http://nama-folder-proyek.test`. Biarkan `npm run dev` tetap