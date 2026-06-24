# Aplikasi CRUD Penjualan Barang

Aplikasi web sederhana untuk technical test posisi IT Programmer. Aplikasi dibuat menggunakan Laravel, RDBMS, Eloquent relationship, autentikasi user, dan CRUD untuk Master Barang serta Transaksi Penjualan.

## Fitur Aplikasi

- Login menggunakan email/username dan password.
- Logout dan proteksi halaman menggunakan middleware `auth`.
- Dashboard ringkasan total barang, total transaksi, dan total penjualan.
- CRUD Master Barang.
- CRUD Transaksi Penjualan.
- Relasi `Barang hasMany Transaksi` dan `Transaksi belongsTo Barang`.
- Harga satuan transaksi otomatis mengambil harga dari Master Barang.
- Total harga transaksi otomatis dihitung dari `jumlah * harga_satuan`.
- Validasi request untuk data barang dan transaksi.
- Seeder user default dan contoh data Master Barang.
- UI Blade sederhana dengan Bootstrap.

## Teknologi

- Laravel 13
- PHP 8.3+
- SQLite default dari `.env.example` atau database RDBMS lain yang didukung Laravel
- Blade Template
- Bootstrap 5
- Eloquent ORM

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Jika menggunakan SQLite:

```bash
touch database/database.sqlite
```

Di Windows PowerShell, gunakan:

```powershell
New-Item -ItemType File -Force database/database.sqlite
```

Pastikan konfigurasi `.env` sesuai database yang digunakan. Default project ini memakai:

```env
DB_CONNECTION=sqlite
```

## Migration dan Seeder

Jalankan migration dan seeder:

```bash
php artisan migrate --seed
```

Jika ingin reset database:

```bash
php artisan migrate:fresh --seed
```

## Menjalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui:

```text
http://127.0.0.1:8000
```

## Akun Login Default

- Email: `admin@example.com`
- Username: `admin`
- Password: `password`

## Cara Menggunakan

1. Buka halaman aplikasi dan login menggunakan akun default.
2. Masuk ke menu Dashboard untuk melihat ringkasan data.
3. Masuk ke menu Master Barang untuk tambah, lihat, edit, dan hapus data barang.
4. Masuk ke menu Transaksi Penjualan untuk tambah, lihat, edit, dan hapus transaksi.
5. Saat memilih barang pada transaksi, harga satuan ditampilkan otomatis dari Master Barang.
6. Saat transaksi disimpan, sistem menghitung `total_harga` secara otomatis.
7. Gunakan tombol Logout pada navbar untuk keluar dari aplikasi.

## Struktur Utama

- `app/Models/Barang.php` — model Master Barang dan relasi transaksi.
- `app/Models/Transaksi.php` — model Transaksi Penjualan dan relasi barang.
- `app/Http/Controllers/Auth/LoginController.php` — login dan logout.
- `app/Http/Controllers/BarangController.php` — CRUD Master Barang.
- `app/Http/Controllers/TransaksiController.php` — CRUD Transaksi Penjualan.
- `database/migrations` — migration tabel user, barang, dan transaksi.
- `database/seeders/DatabaseSeeder.php` — user default dan data barang contoh.
- `resources/views` — Blade template aplikasi.
