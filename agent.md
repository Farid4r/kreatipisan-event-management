# Panduan Agent — Kreatipisan Event Management

## Tujuan dan acuan

Aplikasi ini mengelola layanan wedding Kreatipisan: booking klien, operasional event, jadwal, kru dan tugas, pembayaran manual, dokumentasi privat, dashboard, laporan, dan notifikasi.

Sebelum mengerjakan fitur, baca dokumen berikut dalam urutan prioritas yang ditetapkan proyek:

1. `PRD.MD` untuk kebutuhan produk, role, batas fitur, dan aturan bisnis.
2. `StyleGuide.md` untuk sistem visual, responsivitas, dan aksesibilitas.
3. `Task.md` untuk arsitektur, tahapan, acceptance criteria, dan tata cara pengerjaan.

Jika instruksi bertentangan, jangan menebak: laporkan konflik dan minta arahan. Kerjakan hanya phase yang sedang diminta; berhenti setelah acceptance criteria phase itu selesai. Jangan memulai phase berikutnya tanpa persetujuan pengguna.

## Stack dan struktur

- PHP 8.2+, Laravel 12, Eloquent, Blade, Tailwind CSS 4, Alpine.js, Vite.
- MySQL 8 adalah target aplikasi. PHPUnit dijalankan dengan SQLite in-memory melalui `phpunit.xml`.
- Spatie Laravel Permission mengelola role dan permission; pemeriksaan akses wajib di backend, bukan hanya menyembunyikan menu.
- Gunakan struktur Laravel yang ada: `app/Http/Controllers`, `app/Models`, `app/Policies`, `database/migrations`, `database/seeders`, `resources/views`, `routes/web.php`, dan `tests/Feature`.
- Gunakan komponen Blade dan pola yang sudah ada sebelum menambah abstraksi atau dependency.
- Logo brand tersedia di `public/logo.svg`; gunakan aset ini untuk kebutuhan identitas visual, jangan menggantinya dengan logo tiruan.

## Role dan isolasi data

Role utama: `admin`, `organizer`, `crew`, dan `client`. Definisi permission dan assignment awal berada di `database/seeders/RolePermissionSeeder.php`.

- Admin: hak sistem luas sesuai permission.
- Organizer: operasional klien, event, jadwal, penugasan, tugas, pembayaran, dokumentasi, dan laporan; tidak mengelola konfigurasi role/permission.
- Crew: hanya event, rundown, tugas, dan dokumentasi yang terkait penugasannya.
- Client: hanya booking, event, jadwal, pembayaran, profil, dan galeri miliknya.

Selalu periksa ownership/relasi record pada server untuk URL langsung dan operasi tulis. Jangan menganggap ID dari route atau form sudah berwenang.

## Alur domain penting

1. Registrasi publik membuat user ber-role `client` dan profil client dalam transaksi.
2. Client memilih layanan aktif; booking membuat event `pending` serta menyimpan harga layanan sebagai snapshot `event_services.agreed_price`.
3. Organizer mengonfirmasi/menolak booking. Transisi status event mengikuti `Event::canTransitionTo()`.
4. Event terkonfirmasi dapat memiliki rundown dan kru. Pemeriksaan benturan kru harus dilakukan di backend.
5. Organizer membuat tugas untuk penugasan; kru hanya memperbarui tugas penugasannya.
6. Pembayaran dicatat manual. Hanya pembayaran `verified` yang masuk ke total dibayar; jangan mengubah atau menghapus riwayat finansial tanpa aturan bisnis yang jelas.
7. Dokumentasi disimpan pada disk `local` di storage privat dan dikirim melalui route terotorisasi. Jangan memindahkannya ke `public` atau membuat URL publik.
8. Dashboard dan laporan harus memakai data database, filter tervalidasi, serta scope role/ownership yang benar.
9. Notifikasi database harus ditujukan kepada user yang tepat; data privat notifikasi harus tetap terisolasi.

## Batas produk dan perlindungan data

- Payment gateway, verifikasi pembayaran otomatis, WhatsApp API, streaming, AI editing, akuntansi lanjutan, aplikasi mobile, payroll otomatis, dan marketplace vendor berada di luar scope PRD versi ini.
- Jangan menjalankan `migrate:fresh` pada database utama. Jangan menghapus database, file, atau data pengguna untuk merapikan lingkungan.
- Jangan membaca, menampilkan, atau menyalin nilai rahasia dari `.env`; jangan commit `.env` atau kredensial.
- Jangan menambah migration, dependency, framework frontend, atau perubahan schema kecuali diperlukan oleh phase dan dijelaskan alasannya.
- Pertahankan perubahan kerja yang sudah ada. Sebelum menyentuh file, periksa `git status`; jangan menimpa atau membuang perubahan yang bukan bagian dari tugas.
- Untuk operasi database/browser eksternal, gunakan data sintetis dan bersihkan hanya data uji yang dibuat sendiri setelah memastikan identitasnya.

## Visual dan interaksi

Ikuti `StyleGuide.md`: identitas Dark Teal Modern, Deep Teal untuk navigasi/aksi utama, Midnight sebagai dasar, Playfair Display secara selektif, DM Sans untuk UI, komponen konsisten, dan layout desktop/tablet/mobile. Gunakan status tekstual selain warna, label form yang terlihat, fokus keyboard, serta kontrol yang dapat diakses. Jangan menambah framework CSS lain.

## Validasi dan pelaporan

Pilih pemeriksaan sesuai perubahan dan phase:

```powershell
php artisan test
npm run build
vendor/bin/pint <file-PHP-yang-berubah>
git diff --check
```

Jangan mengklaim browser, MySQL, atau deployment sudah diverifikasi kecuali benar-benar dijalankan pada target tersebut. Tes suite menggunakan SQLite tidak membuktikan kompatibilitas MySQL. Untuk setiap phase, laporkan pekerjaan, file berubah, migration/dependency, hasil tes, hal yang belum selesai, dan kendala. Jangan mengubah atau menghapus file SQLite sementara sebelum memeriksa path, tujuan, dan pemakainya.

## Status dan kondisi checkout saat panduan dibuat

- Kode yang ada mencakup alur sampai dashboard dan reporting (Phase 11 menurut riwayat pengerjaan yang tersedia). Phase 12 adalah notifikasi; Phase 13 QA dan Phase 14 deployment/UAS masih tercantum pada `Task.md`.
- `README.md` belum diperbarui dan masih menyatakan Phase 0–4 serta booking belum tersedia. Verifikasi kondisi kode dan `Task.md`, jangan memakai README itu sebagai bukti status terkini.
- Checkout saat panduan dibuat memiliki perubahan Phase 10–11 belum di-commit. Periksa `git status` sebelum bertindak dan jangan membuang perubahan tersebut.
- Status di atas adalah catatan handoff, bukan jaminan kondisi checkout di masa depan. Audit implementasi dan tes aktual sebelum menyatakan suatu phase selesai.
