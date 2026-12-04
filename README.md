# Kelola Buah

Aplikasi web pengelolaan stok toko buah berbasis Laravel.

## Deskripsi

Kelola Buah membantu toko buah mencatat data buah, kategori, dan supplier, serta memantau
keluar-masuk stok. Stok bertambah otomatis saat pembelian dicatat dan berkurang otomatis saat
penjualan dicatat, sehingga stok tidak perlu dihitung manual dan setiap perubahannya punya riwayat.

## Fitur Utama

- **Login / logout** (authentication). Halaman aplikasi hanya bisa diakses setelah login.
- **Hak akses berdasarkan peran (authorization)**: pengguna dibedakan menjadi **Admin** dan **Kasir**.
  Admin dapat mengakses seluruh fitur. Kasir hanya mendapat akses penuh ke fitur Penjualan tidak memiliki akses Pembelian dan fitur lainnya hanya read-only. Akses yang tidak diizinkan
  ditolak di sisi server (HTTP 403), bukan hanya disembunyikan dari menu.
- **CRUD Kategori** (nama unik, tidak bisa dihapus jika masih dipakai buah).
- **CRUD Supplier** (validasi format nomor telepon).
- **CRUD Buah** (dropdown kategori, pencarian nama, penanda stok menipis).
- **Pembelian (stok masuk)**: catat, lihat, dan hapus. Stok bertambah otomatis.
- **Penjualan (stok keluar)**: catat, lihat, dan hapus. Stok berkurang otomatis dan ditolak jika stok tidak cukup.
- **Validasi input** pada semua form, dan **CSRF protection** pada semua form.
- Transaksi database (`DB::transaction`) agar data transaksi dan stok selalu konsisten.

## Teknologi yang Digunakan

- PHP 8.3
- Laravel 13 (Routing, Controller, Eloquent ORM, Migration, Seeder, Blade)
- MySQL / MariaDB
- Bootstrap 5.3 dan Bootstrap Icons (via CDN)
- Laravel UI (authentication)
- Git dan GitHub

## Struktur Database

| Tabel | Keterangan |
|---|---|
| `users` | Pengguna aplikasi (kolom `role`: admin / kasir) |
| `categories` | Kategori buah |
| `suppliers` | Pemasok buah |
| `fruits` | Data buah, harga, satuan, dan stok (relasi ke `categories`) |
| `purchases` | Pembelian / stok masuk (relasi ke `fruits`, `suppliers`, `users`) |
| `sales` | Penjualan / stok keluar (relasi ke `fruits`, `users`) |

Ringkasan relasi: satu kategori memiliki banyak buah; satu buah, supplier, dan user dapat
memiliki banyak pembelian; satu buah dan user dapat memiliki banyak penjualan.

## Cara Menjalankan Aplikasi

**Prasyarat:** PHP 8.3 ke atas, Composer, MySQL/MariaDB, dan Git. (Node.js/npm **tidak diperlukan**
karena Bootstrap dimuat lewat CDN, jadi perlu koneksi internet saat membuka aplikasi.)

1. Clone repository

   ```bash
   git clone https://github.com/USERNAME/NAMA-REPO.git
   cd NAMA-REPO
   ```

2. Install dependency

   ```bash
   composer install
   ```

3. Salin file environment dan buat application key

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   (Di Windows PowerShell: `copy .env.example .env`)

4. Buat database kosong bernama `kelola_buah` (lewat phpMyAdmin / HeidiSQL), lalu sesuaikan
   bagian database di file `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kelola_buah
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Jalankan migration dan seeder

   ```bash
   php artisan migrate:fresh --seed
   ```

6. Jalankan aplikasi

   ```bash
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000` di browser.

## Akun Demo

Dibuat otomatis oleh seeder (khusus untuk pengembangan dan penilaian):

| Role | Email | Password | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@example.com` | `admin12345` | Akses penuh ke seluruh fitur sistem. |
| **Kasir** | `kasir@example.com` | `kasir12345` | Akses penuh pada fitur pembelian; fitur lain hanya lihat (*read*) atau tanpa akses (*no access*). |
