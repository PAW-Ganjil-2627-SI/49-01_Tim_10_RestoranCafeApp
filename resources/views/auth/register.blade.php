<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun - Buku Menu</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <main class="buku-menu">
    <header>
      <p class="label">Restoran &amp; Kafe</p>
      <h1>Buku Menu</h1>
    </header>
    <section class="kotak-form">
      <h2>Daftar Akun</h2>
      @if ($errors->any())
        <ul class="pesan-gagal" role="alert">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      @endif
      <form method="post" action="{{ route('register.store') }}">
        @csrf
        <p><label for="name">Nama</label><br>
          <input id="name" name="name" type="text" autocomplete="name" value="{{ old('name') }}" required></p>
        <p><label for="email">Email</label><br>
          <input id="email" name="email" type="email" autocomplete="username" value="{{ old('email') }}" required></p>
        <p><label for="password">Kata sandi</label><br>
          <input id="password" name="password" type="password" autocomplete="new-password" required></p>
        <p><label for="password_confirmation">Konfirmasi kata sandi</label><br>
          <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></p>
        <div class="aksi-form">
          <button class="tombol-simpan" type="submit">Daftar</button>
          <a class="tombol-batal" href="{{ route('login') }}">Sudah punya akun? Masuk</a>
        </div>
      </form>
    </section>
  </main>
</body>
</html>
