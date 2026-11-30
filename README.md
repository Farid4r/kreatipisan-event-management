# Kreatipisan Event Management

Aplikasi web untuk pengelolaan layanan dan operasional acara Kreatipisan, dibangun dengan Laravel 12, Blade, Tailwind CSS, Alpine.js, Vite, dan MySQL. Kontrol akses menggunakan Spatie Laravel Permission.

## Status pengembangan

Phase 0 sampai Phase 4 mengikuti `Task.md`: inisialisasi, autentikasi dan RBAC, katalog publik, serta manajemen layanan dan klien. Booking dan pengelolaan acara operasional belum tersedia; pekerjaan itu dijadwalkan pada Phase 5.

## Menjalankan aplikasi

Persyaratan: PHP 8.2+, Composer, Node.js, dan MySQL 8.x.

1. Pasang dependency dengan `composer install` dan `npm ci`.
2. Salin `.env.example` menjadi `.env`, lalu atur koneksi MySQL lokal di `.env`.
3. Jalankan `php artisan key:generate`.
4. Jalankan migrasi dan seeder dengan `php artisan migrate --seed`.
5. Jalankan Vite dengan `npm run dev` dan aplikasi dengan `php artisan serve`.

Seeder admin hanya membuat akun jika `ADMIN_NAME`, `ADMIN_EMAIL`, dan `ADMIN_PASSWORD` sudah diatur di `.env`. Jangan commit file `.env` atau kredensial.

## Pemeriksaan

- Tes backend: `php artisan test`
- Build frontend: `npm run build`
- Format PHP: `vendor/bin/pint`

Dokumen kebutuhan, panduan visual, dan tahapan teknis ada di `PRD.MD`, `StyleGuide.md`, dan `Task.md`.
