<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistem Informasi Restoran &amp; Cafe</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <main class="buku-menu">
    <header>
      <p class="label">Studi Kasus 10 &bull; Kelompok 10</p>
      <h1>Restoran &amp; Cafe</h1>
      <p class="pengantar">Sistem Informasi Pelayanan Kuliner dan Manajemen Buku Menu.</p>
    </header>

    <section class="kotak-form">
      <h2 class="judul-form">Akses Sistem</h2>
      <p class="deskripsi">Masuk untuk melihat daftar menu restoran, atau daftar akun baru sebagai pengunjung.</p>
      <div class="aksi-form">
        @auth
          <a class="tombol-simpan" href="{{ route('menu.index') }}">Buka Buku Menu</a>
        @else
          <a class="tombol-simpan" href="{{ route('login') }}">Masuk</a>
          <a class="tombol-batal" href="{{ route('register') }}">Daftar Akun</a>
        @endauth
      </div>
    </section>

    <footer>
      <p class="penutup">Selamat menikmati.</p>
      <p class="catatan">Pengembangan Aplikasi Website &mdash; Laravel MVC &amp; RESTful API.</p>
    </footer>
  </main>
</body>
</html>
