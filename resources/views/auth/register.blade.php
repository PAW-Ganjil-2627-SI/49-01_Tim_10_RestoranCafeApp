<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun - Restoran &amp; Cafe</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.ico') }}">
  <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap-icons/bootstrap-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
</head>
<body>
  <div class="login-wrapper">
    <div class="login-bg-shape login-bg-shape-1"></div>
    <div class="login-bg-shape login-bg-shape-2"></div>

    <div class="login-card">
      <a href="{{ url('/') }}" class="login-brand text-decoration-none">
        <i class="bi bi-asterisk"></i>
        <span>RestoAdmin</span>
      </a>
      <p class="login-subtitle">Daftar Akun baru untuk mengakses Buku Menu</p>

      @if ($errors->any())
        <div class="alert alert-danger py-2 px-3 small" role="alert">
          <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="post" action="{{ route('register.store') }}">
        @csrf
        <div class="login-form-group">
          <label for="name" class="login-form-label">Nama Lengkap</label>
          <div class="login-input-group">
            <i class="bi bi-person input-icon"></i>
            <input id="name" name="name" type="text" class="login-input" autocomplete="name" value="{{ old('name') }}" placeholder="Nama Anda" required>
          </div>
        </div>

        <div class="login-form-group">
          <label for="email" class="login-form-label">Email</label>
          <div class="login-input-group">
            <i class="bi bi-envelope input-icon"></i>
            <input id="email" name="email" type="email" class="login-input" autocomplete="username" value="{{ old('email') }}" placeholder="nama@email.com" required>
          </div>
        </div>

        <div class="login-form-group">
          <label for="password" class="login-form-label">Kata sandi</label>
          <div class="login-input-group">
            <i class="bi bi-shield-lock input-icon"></i>
            <input id="password" name="password" type="password" class="login-input" autocomplete="new-password" placeholder="Minimal 8 karakter" required>
          </div>
        </div>

        <div class="login-form-group">
          <label for="password_confirmation" class="login-form-label">Konfirmasi kata sandi</label>
          <div class="login-input-group">
            <i class="bi bi-shield-check input-icon"></i>
            <input id="password_confirmation" name="password_confirmation" type="password" class="login-input" autocomplete="new-password" placeholder="Ulangi kata sandi" required>
          </div>
        </div>

        <button type="submit" class="btn-login">
          <span>Daftar Akun</span>
          <i class="bi bi-arrow-right"></i>
        </button>
      </form>

      <p class="login-footer-text">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
      </p>
    </div>
  </div>

  <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
