@extends('layouts.app')

@section('title', 'Buku Menu Restoran - Modul A (CRUD)')

@section('content')
  <div class="page-header">
    <div>
      <h1 class="page-title">Buku Menu</h1>
      <p class="page-subtitle">Sajian sederhana untuk momen yang istimewa.</p>
    </div>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('menu.index') }}" class="text-decoration-none text-muted-green">Home</a></li>
        <li class="breadcrumb-item active text-main" aria-current="page">Buku Menu</li>
      </ol>
    </nav>
  </div>

  @if ($pesan)
    <div id="pesan-status" class="alert {{ $pesan['tipe'] === 'gagal' ? 'alert-danger' : 'alert-success' }} alert-dismissible fade show" role="alert">
      {{ $pesan['teks'] }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if (auth()->user()->isAdmin())
    @include('menu.form')
  @endif

  @include('menu.daftar_menu')
@endsection

@push('scripts')
  <script src="{{ asset('js/script.js') }}"></script>
@endpush
