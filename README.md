# Aplikasi CRUD Penjualan Barang

Aplikasi web sederhana untuk technical test posisi **IT Programmer**. Aplikasi ini dibuat menggunakan **Laravel**, **RDBMS**, **Eloquent Relationship**, autentikasi user, serta fitur CRUD untuk **Master Barang** dan **Transaksi Penjualan**.

## Fitur Aplikasi

* Login menggunakan email/username dan password.
* Logout dan proteksi halaman menggunakan middleware `auth`.
* Dashboard ringkasan total barang, total transaksi, dan total penjualan.
* CRUD Master Barang.
* CRUD Transaksi Penjualan.
* Relasi `Barang hasMany Transaksi` dan `Transaksi belongsTo Barang`.
* Harga satuan transaksi otomatis mengambil harga dari Master Barang.
* Total harga transaksi otomatis dihitung dari `jumlah * harga_satuan`.
* Validasi request untuk data barang dan transaksi.
* Seeder user default dan contoh data Master Barang.
* UI Blade mobile-first menggunakan Tailwind CSS CDN.

## Teknologi

* Laravel
* PHP 8.3+
* SQLite
* Blade Template
* Tailwind CSS CDN
* Material Symbols
* Eloquent ORM

## Requirement

Pastikan sudah terinstall:

* PHP 8.3 atau lebih baru
* Composer

Untuk pengguna Windows, disarankan menggunakan Laragon agar PHP dan Composer mudah dikonfigurasi.

## Instalasi Project

Masuk ke folder project:

```bash
cd nama-folder-project
```

Install dependency Laravel:

```bash
composer install
```

Salin file environment:

```bash
copy .env.example .env
```

Untuk Git Bash / Linux / macOS, gunakan:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

## Setup Database

Project ini menggunakan SQLite secara default.

Pastikan konfigurasi `.env` seperti berikut:

```env
DB_CONNECTION=sqlite
```

Buat file database SQLite.

Untuk Windows PowerShell:

```powershell
New-Item -ItemType File -Force database/database.sqlite
```

Untuk Git Bash / Linux / macOS:

```bash
touch database/database.sqlite
```

## Migration dan Seeder

Jalankan migration dan seeder:

```bash
php artisan migrate --seed
```

Jika ingin reset database dari awal:

```bash
php artisan migrate:fresh --seed
```

## Menjalankan Aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## Akun Login Default

Gunakan salah satu data berikut untuk login:

```text
Email    : admin@example.com
Username : admin
Password : password
```

## Cara Menggunakan Aplikasi

1. Buka aplikasi melalui `http://127.0.0.1:8000`.
2. Login menggunakan akun default.
3. Masuk ke menu **Dashboard** untuk melihat ringkasan data.
4. Masuk ke menu **Master Barang** untuk menambah, melihat, mengubah, dan menghapus data barang.
5. Masuk ke menu **Transaksi Penjualan** untuk menambah, melihat, mengubah, dan menghapus transaksi.
6. Saat membuat transaksi, pilih barang dari data Master Barang.
7. Harga satuan akan otomatis mengikuti harga barang yang dipilih.
8. Total harga akan otomatis dihitung dari `jumlah * harga_satuan`.
9. Gunakan tombol **Logout** untuk keluar dari aplikasi.

## Struktur Utama Project

* `app/Models/Barang.php` — model Master Barang dan relasi transaksi.
* `app/Models/Transaksi.php` — model Transaksi Penjualan dan relasi barang.
* `app/Http/Controllers/Auth/LoginController.php` — login dan logout.
* `app/Http/Controllers/BarangController.php` — CRUD Master Barang.
* `app/Http/Controllers/TransaksiController.php` — CRUD Transaksi Penjualan.
* `database/migrations` — migration tabel user, barang, dan transaksi.
* `database/seeders/DatabaseSeeder.php` — user default dan data barang contoh.
* `resources/views` — Blade template aplikasi.

## Catatan

Jika perintah `php` atau `composer` tidak dikenali, pastikan PHP dan Composer sudah masuk ke PATH. Pada Laragon, buka:

```text
Menu → Tools → Path → Add Laragon to PATH
```

Setelah itu tutup terminal, buka kembali terminal, lalu jalankan ulang perintah instalasi.
