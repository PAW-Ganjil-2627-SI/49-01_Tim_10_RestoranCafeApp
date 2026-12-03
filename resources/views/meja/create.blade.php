@extends('layouts.app')

@section('title', 'Tambah Meja Baru - Modul B')

@section('content')
  <div class="page-header">
    <div>
      <h1 class="page-title">Input Meja Baru</h1>
      <p class="page-subtitle">Tambahkan data master meja baru untuk restoran.</p>
    </div>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('meja.index') }}" class="text-decoration-none text-muted-green">Master Meja</a></li>
        <li class="breadcrumb-item active text-main" aria-current="page">Tambah Meja</li>
      </ol>
    </nav>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger" role="alert">
      <ul class="mb-0 ps-3">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="row">
    <div class="col-12 col-lg-6">
      <div class="card border-light shadow-sm p-4">
        <h5 class="card-title mb-4">Tambah Meja</h5>
        <form method="POST" action="{{ route('meja.store') }}">
          @csrf
          <input type="hidden" name="status" value="Available">

          <div class="mb-3">
            <label for="nomor" class="form-label-custom">Nomor Meja *</label>
            <input type="text" class="form-control-custom" name="nomor" id="nomor" maxlength="10"
                   value="{{ old('nomor') }}" placeholder="Contoh: M01" required>
          </div>

          <div class="mb-3">
            <label for="kapasitas" class="form-label-custom">Kapasitas Kursi *</label>
            <select class="form-select" name="kapasitas" id="kapasitas" required>
              <option value="">Pilih kapasitas</option>
              <option value="2" {{ old('kapasitas') == '2' ? 'selected' : '' }}>2 Orang</option>
              <option value="4" {{ old('kapasitas') == '4' ? 'selected' : '' }}>4 Orang</option>
              <option value="8" {{ old('kapasitas') == '8' ? 'selected' : '' }}>8 Orang</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="zonasi" class="form-label-custom">Zonasi *</label>
            <select class="form-select" name="zonasi" id="zonasi" required>
              <option value="">Pilih zonasi</option>
              <option value="Indoor" {{ old('zonasi') == 'Indoor' ? 'selected' : '' }}>Indoor</option>
              <option value="Outdoor" {{ old('zonasi') == 'Outdoor' ? 'selected' : '' }}>Outdoor</option>
              <option value="VIP" {{ old('zonasi') == 'VIP' ? 'selected' : '' }}>VIP</option>
            </select>
          </div>

          <div class="d-flex flex-wrap gap-2 justify-content-end mt-4">
            <a href="{{ route('meja.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn-custom btn-custom-primary">Simpan Meja</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection
