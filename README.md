# Sistem Informasi Restoran & Cafe (Studi Kasus 10 — Kelompok 10)

Aplikasi web berbasis **Laravel** untuk mata kuliah **Pengembangan Aplikasi Website** (Kelompok 10 / Studi Kasus 10).

## Pembagian Modul
- **Individu A — Modul Buku Menu** *(Muhammad Rasya Marcello)*: Pengelolaan master item makanan/minuman/camilan, deskripsi, harga, indikator alergen/halal, dan foto.
- **Individu B — Modul Master Meja & Area** *(Halwa Amali Syazwina)*: Pengelolaan nomor meja, kapasitas kursi (2/4/8), zonasi (Indoor/Outdoor/VIP), dan status.
- **Individu C — Modul Staff & Pegawai** *(M. Athorid Rahikum Mahtum)*: Pengelolaan data pegawai restoran (Chef, Waiter, Kasir), nomor kontak, dan status kerja.

## Cara Menjalankan Lokal (XAMPP / MySQL)
1. Salin `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
2. Install dependensi dan generate key:
   ```bash
   composer install
   php artisan key:generate
   ```
3. Buat database MySQL bernama `restoran_cafe` di phpMyAdmin (XAMPP), lalu jalankan migrasi dan seeder:
   ```bash
   php artisan migrate --seed
   ```
4. Jalankan server lokal:
   ```bash
   php artisan serve
   ```

## Akun Demo (Local)
Kredensial dan token API demo dikonfigurasi melalui `.env` (`MENU_DEMO_*`):
- **Admin**: `admin@menu.test`
- **Pengunjung (User)**: `user@menu.test`

## Endpoint RESTful API (`/api/v1/...`)
Semua endpoint menggunakan header `Authorization: Bearer <token>` dan mengembalikan JSON:
- **Buku Menu**: `GET /api/v1/menu`, `GET /api/v1/menu/{id}`, `POST /api/v1/menu`, `PUT/PATCH /api/v1/menu/{id}`, `DELETE /api/v1/menu/{id}`
- **Master Meja & Area**: `GET /api/v1/meja`, `GET /api/v1/meja/{id}`, `POST /api/v1/meja`, `PUT/PATCH /api/v1/meja/{id}`, `DELETE /api/v1/meja/{id}`
- **Staff & Pegawai**: `GET /api/v1/pegawai`, `GET /api/v1/pegawai/{id}`, `POST /api/v1/pegawai`, `PUT/PATCH /api/v1/pegawai/{id}`, `DELETE /api/v1/pegawai/{id}`
