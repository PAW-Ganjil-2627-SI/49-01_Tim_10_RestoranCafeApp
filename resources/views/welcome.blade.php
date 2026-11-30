<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistem Informasi Restoran &amp; Cafe</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.ico') }}">
  <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap-icons/bootstrap-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
</head>
<body>
  <div class="login-wrapper">
    <div class="login-bg-shape login-bg-shape-1"></div>
    <div class="login-bg-shape login-bg-shape-2"></div>

    <div class="login-card text-center">
      <a href="{{ url('/') }}" class="login-brand text-decoration-none justify-content-center">
        <i class="bi bi-asterisk"></i>
        <span>RestoAdmin</span>
      </a>
      <p class="login-subtitle mb-4">Sistem Informasi Pelayanan Kuliner &amp; Buku Menu (Kelompok 10)</p>

      <div class="d-grid gap-2">
        @auth
          <a href="{{ route('menu.index') }}" class="btn-login text-decoration-none">
            <span>Buka Buku Menu</span>
            <i class="bi bi-arrow-right"></i>
          </a>
        @else
          <a href="{{ route('login') }}" class="btn-login text-decoration-none">
            <span>Masuk</span>
            <i class="bi bi-arrow-right"></i>
          </a>
          <a href="{{ route('register') }}" class="btn btn-outline-success w-100 py-2">
            Daftar Akun Baru
          </a>
        @endauth
      </div>
    </div>
  </div>
  <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
