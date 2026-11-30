# Sistem Informasi Restoran & Cafe (Studi Kasus 10 — Kelompok 10)

Aplikasi web berbasis **Laravel** untuk mata kuliah **Pengembangan Aplikasi Website** (Kelompok 10 / Studi Kasus 10).

## Pembagian Modul
- **Individu A — Modul Buku Menu** *(Muhammad Rasya Marcello)*: Pengelolaan master item makanan/minuman/camilan, deskripsi, harga, indikator alergen/halal, dan foto.
- **Individu B — Modul Master Meja & Area**: Pengelolaan data fisik meja, kapasitas kursi, zonasi, dan status.
- **Individu C — Modul Staff & Pegawai**: Pengelolaan data pegawai restoran, kontak, dan jabatan.

## Cara Menjalankan Lokal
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

## Endpoint RESTful API (`/api/v1/menu`)
Semua endpoint menggunakan header `Authorization: Bearer <token>` dan mengembalikan JSON (`MenuResource`):
- `GET /api/v1/menu` — Daftar seluruh menu (admin & user)
- `GET /api/v1/menu/{id}` — Detail 1 menu (admin & user)
- `POST /api/v1/menu` — Tambah menu baru (khusus admin)
- `PUT/PATCH /api/v1/menu/{id}` — Ubah data menu (khusus admin)
- `DELETE /api/v1/menu/{id}` — Hapus menu (khusus admin)
