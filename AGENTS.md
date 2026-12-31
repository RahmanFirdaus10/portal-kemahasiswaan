# AGENTS.md

Proyek: Portal Kemahasiswaan (direktori UKM dan agenda). Acuan: `docs/PRD.md`.

## Stack
Laravel 13, Blade, Tailwind CSS 4, Alpine.js, MySQL lokal, PostgreSQL (Supabase) untuk produksi, Vercel.

## Perintah
- `composer install && npm install`
- `php artisan migrate --seed`
- `php artisan serve` dan `npm run dev`
- `php artisan test`

## Aturan
- Teks antarmuka berbahasa Indonesia.
- Validasi di server untuk semua input; semua form memakai `@csrf`.
- Rute admin wajib middleware `auth` dan `AdminOnly`.
- Query harus jalan di MySQL dan PostgreSQL (hindari fungsi khusus satu database).
- Tampilan mobile-first, cek di 360 px dan 1366 px.
- Ikuti folder `design/` untuk warna, tipografi, dan tata letak.
- Jangan commit `.env`, API key, atau password.
- Jangan menambah paket tanpa persetujuan.
- Setelah mengubah kode, jalankan tes dan jelaskan perubahannya.
