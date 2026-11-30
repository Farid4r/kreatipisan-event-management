# PRODUCT REQUIREMENTS DOCUMENT (PRD)

# Event Management & Scheduling System

**Product Name:** Event Management & Scheduling System  
**Product Type:** Web-Based Event Management Application  
**Document Version:** 1.0  
**Status:** Initial Specification  
**Date:** November 2026

---

## 1. PRODUCT OVERVIEW

### 1.1 Project Description

Event Management & Scheduling System adalah aplikasi berbasis web yang dirancang untuk membantu pengelolaan operasional penyelenggaraan acara, khususnya wedding organizer dan layanan dokumentasi pernikahan.

Aplikasi ini menyediakan sistem terintegrasi untuk mengelola pemesanan layanan, data klien, informasi acara, jadwal kegiatan (rundown), pembagian tugas kru, pencatatan pembayaran, serta pengelolaan hasil dokumentasi.

Sistem dirancang agar klien dapat melakukan pemesanan layanan melalui website, Event Organizer (EO) dapat mengelola operasional acara melalui dashboard, dan kru dokumentasi dapat melihat serta memperbarui tugas berdasarkan penugasan masing-masing.

Aplikasi ini juga menerapkan Role-Based Access Control (RBAC) untuk memastikan setiap pengguna hanya dapat mengakses fitur sesuai dengan tanggung jawab dan hak aksesnya.

### 1.2 Product Vision

Membangun platform manajemen acara yang terorganisasi, efisien, dan mudah digunakan untuk membantu pengelolaan wedding event dan layanan dokumentasi dalam satu sistem terpusat.

### 1.3 Product Objectives

Tujuan utama pengembangan aplikasi:

1. Mempermudah klien melakukan pemesanan layanan wedding secara online.
2. Memusatkan pengelolaan data klien dan acara.
3. Mempermudah penyusunan jadwal dan rundown acara.
4. Mengorganisasi pembagian tugas kepada kru.
5. Mempermudah pemantauan progres pekerjaan dokumentasi.
6. Menyediakan pencatatan pembayaran secara manual.
7. Memudahkan pengelolaan dan distribusi hasil dokumentasi kepada klien.
8. Menerapkan pengelolaan hak akses berdasarkan role pengguna.
9. Mengurangi ketergantungan pada pencatatan manual dan komunikasi yang tersebar.

### 1.4 Target Users

Target pengguna aplikasi terdiri dari:

- Administrator sistem.
- Event Organizer atau pengelola acara.
- Kru dokumentasi.
- Klien atau calon pelanggan.

---

## 2. PROJECT SCOPE

### 2.1 Business Scope

Aplikasi difokuskan pada pengelolaan layanan:

1. Wedding Organizer.
2. Photography.
3. Videography.
4. Wedding Content Creator.

Sistem mendukung proses mulai dari pemesanan layanan oleh klien hingga pengelolaan acara, penugasan kru, pencatatan pembayaran, dan publikasi dokumentasi kepada klien.

### 2.2 In-Scope Features

Fitur yang termasuk dalam ruang lingkup pengembangan:

- Authentication dan user management.
- Role-Based Access Control (RBAC).
- Client management.
- Service management.
- Online booking.
- Event management.
- Event scheduling dan rundown.
- Crew management.
- Crew assignment.
- Task management.
- Manual payment records.
- Documentation management.
- Client documentation gallery.
- Dashboard dan reporting.
- Notification management.

### 2.3 Out-of-Scope Features

Fitur berikut tidak termasuk dalam target utama versi UAS:

- Payment gateway seperti Midtrans atau Xendit.
- Automatic payment verification.
- WhatsApp API integration.
- Real-time video streaming.
- AI-based photo editing.
- Advanced accounting system.
- Mobile application Android/iOS.
- Automated payroll system.
- Public marketplace untuk vendor eksternal.

Fitur tambahan tersebut dapat dipertimbangkan dalam pengembangan versi berikutnya.

---

## 3. USER ROLES AND ACCESS CONTROL

Sistem memiliki empat role utama.

### 3.1 Administrator

Administrator mempunyai kewenangan tertinggi dalam pengelolaan aplikasi.

Permissions:

- View dashboard.
- Manage users.
- Create, read, update, delete users.
- Manage roles.
- Manage permissions.
- Manage services.
- View all clients.
- View all events.
- View all payment records.
- View all documentations.
- View reports.
- Manage system data.

### 3.2 Event Organizer (EO)

Event Organizer bertanggung jawab atas pengelolaan operasional acara.

Permissions:

- View operational dashboard.
- Manage clients.
- View incoming bookings.
- Confirm bookings.
- Reject bookings.
- Manage events.
- Manage event schedules.
- Manage event services.
- Manage crew assignments.
- Manage tasks.
- Record manual payments.
- Verify payment records.
- Manage documentations.
- View event reports.

EO tidak diperbolehkan mengubah konfigurasi role dan permission administrator.

### 3.3 Crew

Crew merupakan anggota tim yang melaksanakan pekerjaan berdasarkan penugasan.

Permissions:

- View crew dashboard.
- View assigned events.
- View event details.
- View assigned schedules.
- View assigned tasks.
- Update task status.
- Upload documentations.
- View own profile.

Crew hanya boleh mengakses acara, penugasan, dan data dokumentasi yang menjadi tanggung jawabnya.

### 3.4 Client

Client merupakan pengguna yang melakukan pemesanan layanan melalui website.

Permissions:

- Register account.
- Login and logout.
- View available services.
- View service details.
- Create booking.
- View own bookings.
- View booking status.
- View own event details.
- View own event schedules.
- View own payment records.
- View own documentation gallery.
- Update own profile.

Client tidak boleh mengakses data klien lain, mengelola kru, mengubah rundown, atau mengubah status pembayaran yang telah diverifikasi.

### 3.5 RBAC Requirements

Sistem wajib menggunakan Role-Based Access Control.

Ketentuan:

1. Setiap pengguna memiliki role yang ditentukan melalui sistem RBAC.
2. Satu pengguna dapat mempunyai satu atau lebih role jika diperlukan.
3. Setiap role mempunyai sekumpulan permission.
4. Permission harus diperiksa pada backend.
5. Menu dan navigasi frontend harus menyesuaikan permission pengguna.
6. Pengguna tidak boleh mengakses halaman yang tidak diizinkan melalui URL langsung.
7. Administrator mempunyai hak pengelolaan role dan permission.
8. Data antar-klien dan antar-kru harus terisolasi.

RBAC diimplementasikan menggunakan Spatie Laravel Permission.

---

## 4. FUNCTIONAL REQUIREMENTS

## 4.1 Authentication and User Management

**FR-001: User Registration**

Sistem harus menyediakan registrasi akun untuk klien.

Fields:
- Name.
- Email.
- Phone number.
- Password.
- Password confirmation.

Ketentuan:
- Email harus unik.
- Password harus di-hash.
- Registrasi publik secara otomatis memberikan role `client`.
- Profil klien dibuat setelah registrasi berhasil.

**FR-002: Login**

Sistem menyediakan login untuk seluruh role.

Fields:
- Email.
- Password.

Sistem mengarahkan pengguna ke dashboard sesuai role dan hak aksesnya.

**FR-003: Logout**

Pengguna dapat mengakhiri sesi melalui fitur logout.

**FR-004: User Management**

Administrator dapat melakukan CRUD pengguna.

**FR-005: Profile Management**

Pengguna dapat melihat dan memperbarui informasi profil sesuai hak akses.

---

## 4.2 Service Management

**FR-006: Service CRUD**

Administrator dan EO yang mempunyai permission dapat mengelola katalog layanan.

Data layanan:
- Service name.
- Slug.
- Description.
- Base price.
- Active status.

Contoh layanan:
- Wedding Organizer.
- Photography.
- Videography.
- Wedding Content Creator.

Klien hanya dapat melihat layanan yang aktif.

---

## 4.3 Client Management

**FR-007: Client CRUD**

EO dapat mengelola data klien.

Data klien:
- Client name.
- Email.
- Phone.
- Address.
- Notes.

Setiap klien harus terhubung dengan satu akun pengguna.

---

## 4.4 Online Booking Management

**FR-008: Online Booking**

Klien dapat membuat pemesanan melalui website setelah login.

Booking form:

- Event name.
- Groom name.
- Bride name.
- Event date.
- Start time.
- End time.
- Venue.
- Venue address.
- Selected services.
- Additional notes.

Ketentuan:

1. Klien hanya dapat memilih layanan aktif.
2. Satu pemesanan dapat memilih beberapa layanan.
3. Harga layanan disimpan sebagai snapshot pada tabel event_services.
4. Pemesanan awal mempunyai status `pending`.
5. Pemesanan langsung tersimpan sebagai data event.
6. Sistem memberikan informasi bahwa pemesanan menunggu konfirmasi EO.

**FR-009: Booking Confirmation**

EO dapat menerima atau menolak pemesanan.

Status pemesanan:
- pending.
- confirmed.
- rejected.
- cancelled.

Ketentuan:

- EO dapat mengonfirmasi pemesanan.
- EO dapat menolak pemesanan dengan alasan.
- Data pengguna yang melakukan konfirmasi harus dicatat.
- Waktu konfirmasi harus dicatat.
- Klien dapat melihat perubahan status pemesanan.

---

## 4.5 Event Management

**FR-010: Event CRUD**

EO dapat mengelola data acara.

Data acara:

- Client.
- Event name.
- Groom name.
- Bride name.
- Event date.
- Start time.
- End time.
- Venue.
- Venue address.
- Selected services.
- Event status.
- Notes.

Ketentuan:

- Event harus terhubung dengan klien.
- Event dapat mempunyai beberapa layanan.
- Event dapat mempunyai beberapa jadwal.
- Event dapat mempunyai beberapa penugasan kru.
- Event yang telah memiliki aktivitas operasional tidak boleh dihapus sembarangan.
- Event harus memiliki status yang valid.

Event status:
- pending.
- confirmed.
- rejected.
- in_progress.
- completed.
- cancelled.

---

## 4.6 Event Scheduling and Rundown

**FR-011: Event Schedule CRUD**

EO dapat mengelola rundown setiap acara.

Data rundown:

- Event.
- Activity name.
- Start time.
- End time.
- Description.
- Sequence.

Ketentuan:

- Satu acara dapat mempunyai banyak rundown.
- Rundown diurutkan berdasarkan sequence.
- Waktu selesai harus lebih besar dari waktu mulai.
- Kru yang ditugaskan dapat melihat rundown acara.
- Klien dapat melihat jadwal acara yang telah dikonfirmasi.

---

## 4.7 Crew Management

**FR-012: Crew Profile Management**

EO dan administrator dapat mengelola data kru sesuai permission.

Data kru:

- User account.
- Specialization.
- Address.
- Contact information.

Contoh spesialisasi:
- Photographer.
- Videographer.
- Content Creator.
- Wedding Organizer.

Crew mempunyai akun login masing-masing.

---

## 4.8 Crew Assignment

**FR-013: Crew Assignment**

EO dapat menugaskan satu atau beberapa kru pada acara.

Data penugasan:

- Event.
- Crew.
- Position.
- Assignment status.

Ketentuan:

- Satu acara dapat memiliki banyak kru.
- Satu kru dapat mempunyai banyak penugasan.
- Kru tidak boleh mendapatkan penugasan ganda pada acara yang sama.
- Sistem harus memeriksa benturan jadwal kru.
- Kru dapat melihat daftar acara yang ditugaskan kepadanya.

Assignment status:
- assigned.
- accepted.
- declined.
- completed.

---

## 4.9 Task Management

**FR-014: Task CRUD**

EO dapat membuat dan mengelola tugas untuk setiap penugasan kru.

Data tugas:

- Event assignment.
- Task title.
- Description.
- Deadline.
- Task status.

Task status:
- pending.
- in_progress.
- completed.

Ketentuan:

- Setiap tugas terhubung dengan penugasan kru.
- Kru hanya dapat mengubah status tugas miliknya.
- EO dapat memantau progres tugas.
- Perubahan status harus divalidasi backend.

---

## 4.10 Manual Payment Management

**FR-015: Payment Records**

Sistem menyediakan pencatatan pembayaran manual.

Data pembayaran:

- Event.
- Recorded by.
- Amount.
- Payment type.
- Payment method.
- Payment date.
- Payment status.
- Reference number.
- Notes.

Payment type:
- dp.
- installment.
- final_payment.
- other.

Payment method:
- cash.
- bank_transfer.
- other.

Payment status:
- pending.
- verified.
- rejected.

Ketentuan:

1. Sistem tidak menggunakan payment gateway.
2. EO mencatat pembayaran yang diterima.
3. EO melakukan verifikasi pembayaran.
4. Klien dapat melihat riwayat pembayaran miliknya.
5. Klien tidak dapat mengubah status pembayaran.
6. Total pembayaran dan sisa tagihan dapat dihitung dari catatan pembayaran yang telah diverifikasi.
7. Nominal pembayaran tidak boleh bernilai negatif atau nol.

---

## 4.11 Documentation Management

**FR-016: Documentation Upload**

Kru yang ditugaskan dapat mengunggah hasil dokumentasi.

Data dokumentasi:

- Event.
- Uploaded by.
- Title.
- File path.
- File type.
- Description.

File type:
- photo.
- video.

Ketentuan:

- File disimpan menggunakan Laravel Storage.
- Database hanya menyimpan path file.
- Format file dan ukuran harus divalidasi.
- Hanya kru yang ditugaskan dan EO yang berwenang mengelola dokumentasi.
- File harus terhubung dengan acara yang benar.

**FR-017: Client Documentation Gallery**

Klien dapat melihat dokumentasi melalui dashboard masing-masing.

Ketentuan:

- Klien hanya dapat melihat dokumentasi dari acara miliknya.
- File dokumentasi tidak boleh tersedia melalui akses publik tanpa otorisasi.
- Sistem menggunakan authorized file delivery atau signed URL dengan masa berlaku.
- Klien tidak dapat menghapus dokumentasi.

---

## 4.12 Notification Management

**FR-018: Notifications**

Sistem menyediakan notifikasi internal.

Contoh notifikasi:

- Pemesanan berhasil dikirim.
- Pemesanan dikonfirmasi.
- Pemesanan ditolak.
- Kru mendapatkan penugasan.
- Tugas baru diberikan.
- Status tugas diperbarui.
- Dokumentasi baru tersedia.
- Pembayaran diverifikasi.

Pengguna dapat melihat notifikasi dan menandainya sebagai telah dibaca.

---

## 4.13 Dashboard and Reporting

**FR-019: Role-Based Dashboard**

Setiap role memiliki dashboard yang berbeda.

Admin Dashboard:
- Total users.
- Total clients.
- Total events.
- Total services.
- Total crews.
- Event statistics.
- Recent activities.

EO Dashboard:
- Total bookings.
- Pending bookings.
- Confirmed events.
- Upcoming events.
- Ongoing events.
- Task progress.
- Payment summaries.

Crew Dashboard:
- Assigned events.
- Upcoming assignments.
- Pending tasks.
- In-progress tasks.
- Completed tasks.

Client Dashboard:
- Total bookings.
- Pending bookings.
- Confirmed events.
- Upcoming event.
- Payment summary.
- Latest documentation.

**FR-020: Reporting**

EO dan administrator dapat melihat laporan acara berdasarkan:
- Periode tanggal.
- Status acara.
- Layanan.
- Klien.

Laporan pembayaran dapat menampilkan:
- Total nilai pembayaran terverifikasi.
- Total pembayaran per acara.
- Sisa tagihan berdasarkan nilai layanan dikurangi pembayaran terverifikasi.

---

## 5. BUSINESS RULES

Aturan bisnis utama aplikasi:

**BR-001:** Setiap klien harus mempunyai akun pengguna.

**BR-002:** Setiap kru harus mempunyai akun pengguna.

**BR-003:** Setiap klien hanya dapat melihat data acara miliknya.

**BR-004:** Pemesanan baru memiliki status pending.

**BR-005:** Pemesanan hanya dapat dikonfirmasi atau ditolak oleh EO yang mempunyai permission.

**BR-006:** Pemesanan yang dikonfirmasi dapat diproses menjadi acara operasional.

**BR-007:** Satu acara dapat menggunakan beberapa layanan.

**BR-008:** Harga layanan saat pemesanan disimpan pada event_services dan tidak mengikuti perubahan harga katalog di kemudian hari.

**BR-009:** Satu acara dapat mempunyai beberapa rundown.

**BR-010:** Satu acara dapat mempunyai beberapa kru.

**BR-011:** Kru hanya dapat melihat tugas dan acara yang ditugaskan kepadanya.

**BR-012:** Sistem harus memeriksa benturan jadwal kru sebelum penugasan disimpan.

**BR-013:** Setiap penugasan kru dapat mempunyai beberapa tugas.

**BR-014:** Kru hanya dapat memperbarui status tugas yang menjadi tanggung jawabnya.

**BR-015:** Pembayaran dicatat dan diverifikasi secara manual oleh EO.

**BR-016:** Klien hanya dapat melihat riwayat pembayaran miliknya.

**BR-017:** Dokumentasi harus terhubung dengan acara.

**BR-018:** Klien hanya dapat melihat hasil dokumentasi acara miliknya.

**BR-019:** Data operasional yang memiliki riwayat transaksi tidak boleh dihapus secara sembarangan.

**BR-020:** Semua validasi otorisasi harus dilakukan di backend.

---

## 6. USER FLOW

### 6.1 Client Booking Flow

1. Klien membuka website.
2. Klien melakukan registrasi.
3. Klien login.
4. Klien melihat katalog layanan.
5. Klien memilih layanan.
6. Klien mengisi formulir pemesanan.
7. Sistem memvalidasi data.
8. Sistem menyimpan pemesanan dengan status pending.
9. Klien menerima notifikasi.
10. EO memproses pemesanan.
11. Klien melihat hasil konfirmasi.

### 6.2 Event Organizer Flow

1. EO login.
2. EO membuka dashboard.
3. EO melihat pemesanan masuk.
4. EO memeriksa informasi klien dan acara.
5. EO menerima atau menolak pemesanan.
6. Jika diterima, EO mengelola detail acara.
7. EO mengatur rundown.
8. EO memilih kru.
9. EO memberikan tugas.
10. EO mencatat dan memverifikasi pembayaran.
11. EO memantau progres acara.
12. EO memastikan dokumentasi tersedia untuk klien.

### 6.3 Crew Flow

1. Kru login.
2. Kru membuka dashboard.
3. Kru melihat daftar penugasan.
4. Kru membuka detail acara.
5. Kru melihat rundown.
6. Kru melihat tugas.
7. Kru memperbarui status pekerjaan.
8. Kru mengunggah dokumentasi.
9. Kru menyelesaikan tugas.

### 6.4 Client Documentation Flow

1. Klien login.
2. Klien membuka dashboard.
3. Klien memilih acara.
4. Klien membuka galeri dokumentasi.
5. Sistem memverifikasi kepemilikan acara.
6. Klien melihat atau mengakses dokumentasi.

---

## 7. DATABASE REQUIREMENTS

Database menggunakan MySQL.

Nama database:
`event_management_db`

### 7.1 Application Tables

1. users
2. clients
3. services
4. events
5. event_services
6. event_schedules
7. crew_profiles
8. event_assignments
9. tasks
10. documentations
11. payment_records
12. notifications

### 7.2 RBAC Tables

Menggunakan struktur bawaan Spatie Laravel Permission:

1. roles
2. permissions
3. model_has_roles
4. model_has_permissions
5. role_has_permissions

### 7.3 Important Relationships

- User hasOne Client.
- User hasOne CrewProfile.
- Client hasMany Events.
- Event belongsTo Client.
- Event belongsToMany Services.
- Event hasMany EventSchedules.
- Event hasMany EventAssignments.
- CrewProfile hasMany EventAssignments.
- EventAssignment hasMany Tasks.
- Event hasMany Documentations.
- Event hasMany PaymentRecords.
- User hasMany Notifications.

### 7.4 Database Constraints

- Primary key menggunakan BIGINT auto increment, kecuali UUID bawaan Laravel Notifications.
- Foreign key harus didefinisikan.
- Email harus UNIQUE.
- Client user_id harus UNIQUE.
- Crew user_id harus UNIQUE.
- Event-service combination harus UNIQUE.
- Event-crew assignment combination harus UNIQUE.
- Harga menggunakan DECIMAL(12,2).
- Tanggal menggunakan DATE.
- Waktu menggunakan TIME.
- Waktu pencatatan menggunakan TIMESTAMP atau DATETIME sesuai kebutuhan.

---

## 8. TECHNOLOGY STACK

### 8.1 Backend

**Laravel 12**

Digunakan sebagai backend framework untuk:
- Routing.
- Controllers.
- Models.
- Eloquent ORM.
- Authentication.
- Authorization.
- Validation.
- File storage.
- Database migrations.
- Notifications.

### 8.2 Frontend

**Blade Template Engine**

Digunakan untuk membangun antarmuka server-rendered yang terintegrasi langsung dengan Laravel.

**Tailwind CSS**

Digunakan sebagai framework utama untuk styling.

Ketentuan:
- Utility-first CSS.
- Responsive layout.
- Reusable components.
- Consistent spacing.
- Consistent typography.
- Responsive dashboard.
- Accessible UI components.

**Alpine.js**

Digunakan untuk interaksi frontend ringan apabila diperlukan, seperti:
- Dropdown.
- Modal.
- Sidebar.
- Tabs.
- Mobile navigation.
- Interactive filters.

Tidak diperlukan frontend framework terpisah seperti React atau Vue untuk versi awal.

### 8.3 Database

**MySQL 8.x**

Digunakan untuk penyimpanan data relasional.

### 8.4 Authorization

**Spatie Laravel Permission**

Digunakan untuk:
- Role management.
- Permission management.
- Role-permission relationship.
- Middleware authorization.

### 8.5 Development Tools

- Visual Studio Code.
- Composer.
- PHP.
- Node.js dan npm.
- Vite.
- Git dan GitHub.
- Laragon atau XAMPP.

### 8.6 Deployment

Aplikasi harus dapat diakses secara online melalui hosting yang mendukung Laravel 12 dan MySQL.

Persyaratan deployment:
- PHP version compatible with Laravel 12.
- MySQL database.
- Composer dependencies.
- Production environment configuration.
- Public storage access where appropriate.
- HTTPS.
- Production asset build.

---

## 9. UI/UX REQUIREMENTS

### 9.1 General Design Direction

Aplikasi menggunakan desain modern, profesional, minimalis, dan mudah digunakan.

Karakteristik desain:
- Clean interface.
- Modern dashboard.
- Consistent typography.
- Clear visual hierarchy.
- Comfortable spacing.
- Consistent component styling.
- Responsive layouts.
- Minimal unnecessary decoration.

### 9.2 Layout Structure

Authenticated dashboard menggunakan struktur:

- Sidebar navigation.
- Top navigation bar.
- Main content area.
- Page title and breadcrumbs.
- Dashboard cards.
- Data tables.
- Forms.
- Modal dialogs.
- Notification area.

### 9.3 Responsive Design

Aplikasi harus mendukung:

- Desktop.
- Laptop.
- Tablet.
- Mobile phone.

Sidebar harus dapat berubah menjadi mobile navigation pada layar kecil.

Tabel data harus memiliki solusi responsive, seperti horizontal scrolling atau tampilan alternatif.

### 9.4 UI Components

Komponen yang perlu dibuat secara reusable:

- Primary button.
- Secondary button.
- Danger button.
- Input field.
- Select field.
- Textarea.
- Form validation message.
- Data table.
- Search field.
- Filter dropdown.
- Pagination.
- Modal.
- Status badge.
- Confirmation dialog.
- Alert notification.
- Dashboard statistic card.
- Empty state.
- Loading state.

### 9.5 Status Color Consistency

Gunakan warna status yang konsisten:

- Pending: Amber.
- Confirmed: Blue.
- In Progress: Indigo.
- Completed: Green.
- Rejected: Red.
- Cancelled: Gray.

---

## 10. NON-FUNCTIONAL REQUIREMENTS

### 10.1 Security

- Password harus di-hash menggunakan mekanisme Laravel.
- Menggunakan CSRF protection.
- Menggunakan Laravel validation.
- Mencegah SQL injection melalui Eloquent dan parameterized queries.
- Menerapkan authorization pada setiap endpoint sensitif.
- Melindungi data klien.
- Membatasi akses file dokumentasi.
- Memvalidasi file upload.
- Tidak menyimpan password atau secret dalam source code.
- Menggunakan HTTPS pada production.

### 10.2 Performance

- Menggunakan pagination untuk daftar data.
- Menggunakan eager loading untuk mencegah N+1 queries.
- Mengoptimalkan ukuran gambar.
- Menghindari query database yang tidak diperlukan.
- Menggunakan caching jika diperlukan.

### 10.3 Maintainability

- Mengikuti konvensi Laravel.
- Memisahkan Controller, Model, dan View.
- Menggunakan reusable Blade components.
- Menggunakan Form Request untuk validasi yang kompleks.
- Menggunakan Policy untuk otorisasi data.
- Menggunakan migration dan seeder.
- Menghindari duplikasi kode.

### 10.4 Reliability

- Menjaga integritas foreign key.
- Menggunakan database transactions untuk proses multi-tabel.
- Memvalidasi status perubahan acara.
- Menangani kesalahan upload file.
- Menyediakan feedback untuk setiap proses CRUD.

### 10.5 Usability

- Navigasi harus mudah dipahami.
- Formulir memiliki label yang jelas.
- Pesan kesalahan mudah dipahami.
- Status acara mudah dikenali.
- Pengguna mendapatkan feedback setelah tindakan berhasil atau gagal.

---

## 11. ACCEPTANCE CRITERIA

Aplikasi dinyatakan memenuhi kebutuhan UAS apabila kriteria berikut berhasil diuji.

### Authentication

- [ ] Pengguna dapat login dan logout.
- [ ] Klien dapat melakukan registrasi.
- [ ] Registrasi otomatis mendapatkan role client.
- [ ] Dashboard menyesuaikan role pengguna.

### RBAC

- [ ] Terdapat minimal tiga role.
- [ ] Sistem memiliki empat role utama.
- [ ] Admin dapat mengelola role dan permission.
- [ ] Pengguna tidak dapat mengakses halaman tanpa permission.
- [ ] Isolasi data klien dan kru berjalan.

### CRUD

- [ ] CRUD clients berjalan.
- [ ] CRUD services berjalan.
- [ ] CRUD events berjalan.
- [ ] CRUD event schedules berjalan.
- [ ] CRUD crew berjalan.
- [ ] CRUD tasks berjalan.

### Booking

- [ ] Klien dapat mengirim pemesanan.
- [ ] Pemesanan mempunyai status pending.
- [ ] EO dapat mengonfirmasi pemesanan.
- [ ] EO dapat menolak pemesanan.
- [ ] Klien dapat melihat status pemesanan.

### Scheduling

- [ ] EO dapat mengelola rundown.
- [ ] Rundown dapat ditampilkan berdasarkan urutan.
- [ ] Kru dapat melihat rundown acara yang ditugaskan.

### Crew and Tasks

- [ ] EO dapat menugaskan kru.
- [ ] Kru dapat melihat tugas masing-masing.
- [ ] Kru dapat memperbarui status tugas.
- [ ] Sistem mencegah penugasan kru yang bentrok jadwalnya.

### Payment

- [ ] EO dapat mencatat pembayaran.
- [ ] EO dapat memverifikasi pembayaran.
- [ ] Klien dapat melihat riwayat pembayaran.
- [ ] Sistem dapat menghitung sisa tagihan.

### Documentation

- [ ] Kru dapat mengunggah dokumentasi.
- [ ] Dokumentasi terhubung dengan acara.
- [ ] Klien dapat melihat dokumentasi miliknya.
- [ ] Klien tidak dapat melihat dokumentasi acara lain.

### Deployment

- [ ] Aplikasi dapat diakses melalui URL hosting.
- [ ] Database production berjalan.
- [ ] Akun demo tersedia untuk empat role.
- [ ] Source code dapat diserahkan.
- [ ] SQL database dapat diekspor.
- [ ] Dokumentasi aplikasi tersedia.

---

## 12. DEVELOPMENT PRIORITIES

Pengembangan dilakukan secara bertahap.

### Phase 1 — Foundation

- Laravel setup.
- MySQL configuration.
- Tailwind CSS setup.
- Authentication.
- User management.
- RBAC.
- Role-based dashboard.

### Phase 2 — Core Management

- Service management.
- Client management.
- Event management.
- Online booking.
- Booking confirmation.

### Phase 3 — Operational Management

- Event scheduling.
- Rundown management.
- Crew management.
- Crew assignment.
- Task management.

### Phase 4 — Financial and Documentation

- Manual payment records.
- Payment verification.
- Documentation upload.
- Client documentation gallery.

### Phase 5 — Reporting and Finalization

- Dashboard statistics.
- Reports.
- Notifications.
- Testing.
- Bug fixing.
- Deployment.
- Documentation.

---

## 13. DEVELOPMENT GUIDELINES FOR AI AGENT

AI Agent yang bertugas membangun aplikasi harus mengikuti ketentuan berikut.

1. Jadikan dokumen PRD ini sebagai sumber utama kebutuhan produk.
2. Jangan menambahkan fitur di luar scope tanpa persetujuan.
3. Gunakan Laravel 12 sebagai backend utama.
4. Gunakan Blade dan Tailwind CSS untuk frontend.
5. Gunakan MySQL sebagai database.
6. Gunakan Spatie Laravel Permission untuk RBAC.
7. Ikuti konvensi dan best practices Laravel.
8. Gunakan migration untuk seluruh struktur database.
9. Gunakan Eloquent ORM untuk operasi database.
10. Terapkan authorization pada backend, bukan hanya frontend.
11. Gunakan reusable components untuk UI.
12. Pastikan tampilan responsive.
13. Pastikan seluruh fitur CRUD berjalan.
14. Jangan menggunakan mock data sebagai pengganti fitur backend yang sebenarnya.
15. Jangan mengklaim fitur selesai sebelum melakukan pengujian.
16. Buat seeder untuk data awal dan akun demo.
17. Pastikan data antar-role terisolasi.
18. Implementasikan fitur secara bertahap dan validasi setiap tahap.
19. Jangan mengubah struktur database yang sudah disepakati tanpa menjelaskan dampaknya dan mendapatkan persetujuan.
20. Perbarui dokumentasi teknis jika terjadi perubahan arsitektur.

---

## 14. PROJECT SUCCESS METRICS

Keberhasilan project diukur berdasarkan:

- Seluruh empat role dapat digunakan.
- Minimal tiga modul CRUD berfungsi penuh.
- RBAC berjalan dengan benar.
- Proses pemesanan berjalan dari klien hingga konfirmasi EO.
- Jadwal dan penugasan kru dapat dikelola.
- Pembayaran manual dapat dicatat.
- Dokumentasi dapat diakses oleh klien yang berhak.
- Tidak ditemukan akses tidak sah pada pengujian otorisasi.
- Aplikasi berhasil di-hosting.
- Dokumentasi UAS tersedia dan lengkap.

---

## 15. FINAL PRODUCT DEFINITION

Event Management & Scheduling System merupakan aplikasi manajemen acara berbasis web yang berfokus pada pengelolaan wedding organizer dan layanan dokumentasi.

Aplikasi mengintegrasikan proses pemesanan online, manajemen acara, penjadwalan, pembagian tugas kru, pencatatan pembayaran manual, dan pengelolaan dokumentasi dalam satu platform.

Dengan menggunakan Laravel 12, Blade, Tailwind CSS, MySQL, dan Spatie Laravel Permission, sistem dirancang agar memiliki struktur yang terorganisasi, keamanan akses berbasis role, serta kemudahan pengembangan dan pemeliharaan.

**End of Product Requirements Document.**