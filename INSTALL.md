# Panduan Instalasi & Integrasi File

Dokumen ini menjelaskan cara mengintegrasikan file-file dari paket ini ke dalam project Laravel yang baru saja kamu install.

## Langkah 1 — Pastikan Setup Dasar Sudah Selesai

Sebelum menggunakan file-file di repo ini, kamu harus sudah menjalankan command berikut di folder `library-system` lokal kamu:

```bash
composer create-project laravel/laravel library-system
cd library-system
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install && npm run build
```

Jika `php artisan migrate` sudah berhasil membuat tabel `users`, `sessions`, dan `cache`, berarti setup dasar Laravel + Breeze sudah OK.

## Langkah 2 — Copy File dari Paket Ini

Struktur folder di paket ini **mirror** dengan struktur Laravel. Copy file-file ini ke folder yang sesuai di project kamu:

### File BARU (tidak ada di Laravel default — tinggal salin)

```
database/migrations/
├── 2026_05_15_100001_add_status_to_users_table.php
├── 2026_05_15_100002_create_books_table.php
├── 2026_05_15_100003_create_loans_table.php
└── 2026_05_15_100004_create_loan_details_table.php

database/seeders/
└── BookSeeder.php

app/Models/
├── Book.php
├── Loan.php
└── LoanDetail.php

app/Http/Controllers/
├── HomeController.php
├── BookController.php
└── LoanController.php

resources/views/
├── home.blade.php
├── books/search.blade.php
└── loans/
    ├── create.blade.php
    ├── cart.blade.php
    └── confirm.blade.php
```

### File yang MENGGANTI file existing (timpa)

```
app/Models/User.php                         ← timpa (menambah relasi `loans` & kolom `status`)
database/seeders/DatabaseSeeder.php         ← timpa (memanggil BookSeeder)
routes/web.php                              ← timpa (routes lengkap aplikasi)
resources/views/layouts/app.blade.php       ← timpa (custom tema)
resources/views/layouts/guest.blade.php     ← timpa (custom tema)
resources/views/layouts/navigation.blade.php ← timpa (navigasi custom)
resources/views/auth/login.blade.php        ← timpa (custom tema & bahasa Indonesia)
resources/views/auth/register.blade.php     ← timpa (custom tema & bahasa Indonesia)
```

## Langkah 3 — Jalankan Migrasi & Seeder

Setelah semua file di-copy, di terminal:

```bash
# Jika sudah pernah migrate sebelumnya, fresh dulu
php artisan migrate:fresh

# Isi data dummy buku
php artisan db:seed --class=BookSeeder
```

## Langkah 4 — Build Assets & Jalankan Server

```bash
# Terminal 1
npm run dev

# Terminal 2
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser.

## Langkah 5 — Test Manual Flow

1. **Register**: Buat akun baru di `/register`
2. **Login**: Login dengan akun tadi
3. **Cari Buku**: Klik "Cari Buku" di navbar, coba search "algoritma" atau biarkan kosong untuk lihat semua
4. **Pinjam Buku**:
   - Klik "Pinjam Buku" → cari buku → klik "Pilih" → atur durasi → "Tambah ke Daftar"
   - Klik "Tinjau & Konfirmasi" di sidebar kanan
   - Klik "Konfirmasi Peminjaman"
5. **Logout**: Klik avatar di pojok kanan atas → Logout

## Langkah 6 — Push ke GitHub

```bash
cd library-system

# Inisialisasi git (kalau belum)
git init
git branch -M main

# .gitignore sudah ada bawaan Laravel, tidak perlu buat baru

# Stage semua file
git add .
git commit -m "Initial commit: Sistem Peminjaman Buku Perpustakaan"

# Buat repo baru di github.com (jangan inisialisasi dengan README)
# Lalu push:
git remote add origin https://github.com/<username>/library-system.git
git push -u origin main
```

## Troubleshooting

**Error: "Class HomeController not found"**
→ Jalankan `composer dump-autoload`

**Error: "Foreign key constraint fails"**
→ Pastikan urutan migrasi benar. Jalankan `php artisan migrate:fresh` untuk reset.

**Tampilan tanpa style / font tidak muncul**
→ Pastikan `npm run dev` berjalan di terminal terpisah. Tailwind compile by demand.

**View `auth.login` not found**
→ Pastikan Breeze sudah ter-install via `php artisan breeze:install blade`.

**Halaman blank putih**
→ Cek `storage/logs/laravel.log` untuk error detail. Pastikan `.env` sudah diisi dengan `APP_KEY` (jalankan `php artisan key:generate`).
