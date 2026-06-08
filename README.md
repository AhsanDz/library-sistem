# Sistem Peminjaman Buku Perpustakaan

> **Implementasi dan Pengujian Sistem Informasi — Kelas TI-D**
> Program Studi Sistem Informasi, Fakultas Ilmu Komputer, Universitas Brawijaya
> Dosen Pengampu: Mega Satya C, S.Kom, M.T

Aplikasi web responsive untuk peminjaman buku perpustakaan, dibangun menggunakan **Laravel 12** dengan stack Blade + Tailwind CSS. Sistem ini mencakup tiga fitur inti: **autentikasi pengguna**, **pencarian buku**, dan **peminjaman buku** dengan validasi durasi maksimal 3 hari dan kuota maksimal 10 buku per transaksi.

## Tim Pengembang — Kelompok 3

| Nama | NIM | Peran |
| --- | --- | --- |
| Alfarel Abhipraya | 245150707111041 | Project Manager (Ketua) |
| Ahsan Faqih | 245150707111027 | Programmer |
| Muhammad Farhan Muzakkiy | 245150707111048 | Research |
| Mukhamad Irfan Nur Khakim | 245150701111021 | SQA |

## Tech Stack

- **Framework:** Laravel 12 (PHP 8.2+)
- **Database:** MySQL 8 (via XAMPP)
- **Frontend:** Blade Templates + Tailwind CSS + Alpine.js
- **Auth Scaffolding:** Laravel Breeze (Blade preset)
- **Build Tool:** Vite + npm

## Fitur Sistem

### US-01 — Mencari Buku
- Halaman pencarian buku berdasarkan judul, penulis, atau ISBN
- Tampilan grid hasil pencarian dengan status ketersediaan
- State kosong yang informatif jika buku tidak ditemukan

### US-02 — Meminjam Buku
- Form peminjaman dengan pencarian buku terintegrasi
- Validasi durasi peminjaman maksimal **3 hari**
- Pembatasan jumlah buku maksimal **10 buku** per transaksi
- Keranjang peminjaman dengan kemampuan tambah/hapus buku sebelum konfirmasi
- Halaman konfirmasi akhir sebelum transaksi disimpan

### US-03 — Autentikasi Pengguna
- Registrasi akun dengan validasi email unik
- Login & logout dengan sesi terenkripsi
- Password di-hash menggunakan bcrypt (bawaan Laravel)
- Proteksi halaman peminjaman hanya untuk user terautentikasi

## Struktur Database

Sistem menggunakan empat tabel utama yang berelasi:

```
users           ── 1:N ── loans ── 1:N ── loan_details ── N:1 ── books
(peminjam)               (peminjaman)        (dipinjam)         (buku)
```

Tabel `users` merupakan implementasi entitas `Peminjam` pada ERD logical, dengan tambahan kolom `email` dan `password` ter-hash untuk mendukung kebutuhan autentikasi (US-03).

## Instalasi & Setup

### Prasyarat

- PHP 8.2 atau lebih baru
- Composer
- Node.js & npm
- XAMPP (atau MySQL 8 standalone)

### Langkah Instalasi

```bash
# 1. Clone repository
git clone https://github.com/<username>/library-system.git
cd library-system

# 2. Install dependencies
composer install
npm install

# 3. Setup environment
cp .env.example .env
php artisan key:generate
```

### Konfigurasi Database

Buat database baru di phpMyAdmin (XAMPP) bernama `library_system`, kemudian edit `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_system
DB_USERNAME=root
DB_PASSWORD=
```

### Migrasi & Seeding

```bash
# Jalankan migrasi
php artisan migrate

# Isi data dummy buku
php artisan db:seed --class=BookSeeder
```

### Menjalankan Aplikasi

Buka dua terminal:

```bash
# Terminal 1 — Laravel development server
php artisan serve

# Terminal 2 — Vite asset compiler
npm run dev
```

Akses aplikasi di `http://127.0.0.1:8000`.

## Struktur Folder Utama

```
library-system/
├── app/
│   ├── Models/              # Book, Loan, LoanDetail, User
│   └── Http/Controllers/    # HomeController, BookController, LoanController
├── database/
│   ├── migrations/          # Schema definition
│   └── seeders/             # BookSeeder
├── resources/
│   └── views/
│       ├── auth/            # Login & Register
│       ├── books/           # Pencarian buku
│       ├── loans/           # Form, keranjang, konfirmasi
│       └── layouts/         # App layout, navigasi
└── routes/
    └── web.php              # Definisi rute aplikasi
```

## Pemetaan Requirement ke Implementasi

| Requirement | Implementasi |
| --- | --- |
| FR-01 — Halaman pencarian | `BookController@index` + `books/search.blade.php` |
| FR-02 — Input judul & hasil | Query Eloquent dengan `LIKE` pada kolom judul/penulis/isbn |
| FR-03 — Pesan error tidak ditemukan | Empty state pada `books/search.blade.php` |
| FR-05 — Form peminjaman | `LoanController@create` + `loans/create.blade.php` |
| FR-07 — Validasi durasi max 3 hari | Validation rule `max:3` pada `LoanController@addToCart` |
| FR-10 — Batas max 10 buku | Validation custom pada session cart |
| FR-11 — Konfirmasi peminjaman | `LoanController@store` + flash message |
| FR-12 s.d. FR-18 — Auth flow | Laravel Breeze + custom views |
| NFR-04 — Password hashing | Bawaan Laravel (`bcrypt`) |

## Lisensi

Project ini dibuat untuk keperluan akademik mata kuliah Implementasi dan Pengujian Sistem Informasi, Program Studi Sistem Informasi, Universitas Brawijaya.

---

© 2026 Kelompok 3 — Kelas TI-D
