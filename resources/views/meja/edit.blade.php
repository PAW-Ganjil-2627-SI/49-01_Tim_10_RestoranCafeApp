@extends('layouts.app')

@section('title', 'Ubah Detail Meja - Modul B')

@section('content')
  <div class="page-header">
    <div>
      <h1 class="page-title">Ubah Detail Meja</h1>
      <p class="page-subtitle">Perbarui informasi nomor, kapasitas, zonasi, atau status meja.</p>
    </div>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('meja.index') }}" class="text-decoration-none text-muted-green">Master Meja</a></li>
        <li class="breadcrumb-item active text-main" aria-current="page">Ubah Meja</li>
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
        <h5 class="card-title mb-4">Edit Meja #{{ $meja->nomor }}</h5>
        <form method="POST" action="{{ route('meja.update', $meja->id) }}">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label for="nomor" class="form-label-custom">Nomor Meja *</label>
            <input type="text" class="form-control-custom" name="nomor" id="nomor" maxlength="10"
                   value="{{ old('nomor', $meja->nomor) }}" required>
          </div>

          <div class="mb-3">
            <label for="kapasitas" class="form-label-custom">Kapasitas Kursi *</label>
            <select class="form-select" name="kapasitas" id="kapasitas" required>
              <option value="2" {{ old('kapasitas', $meja->kapasitas) == 2 ? 'selected' : '' }}>2 Orang</option>
              <option value="4" {{ old('kapasitas', $meja->kapasitas) == 4 ? 'selected' : '' }}>4 Orang</option>
              <option value="8" {{ old('kapasitas', $meja->kapasitas) == 8 ? 'selected' : '' }}>8 Orang</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="zonasi" class="form-label-custom">Zonasi *</label>
            <select class="form-select" name="zonasi" id="zonasi" required>
              <option value="Indoor" {{ old('zonasi', $meja->zonasi) == 'Indoor' ? 'selected' : '' }}>Indoor</option>
              <option value="Outdoor" {{ old('zonasi', $meja->zonasi) == 'Outdoor' ? 'selected' : '' }}>Outdoor</option>
              <option value="VIP" {{ old('zonasi', $meja->zonasi) == 'VIP' ? 'selected' : '' }}>VIP</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="status" class="form-label-custom">Status Meja *</label>
            <select class="form-select" name="status" id="status" required>
              <option value="Available" {{ old('status', $meja->status) == 'Available' ? 'selected' : '' }}>Available</option>
              <option value="Occupied" {{ old('status', $meja->status) == 'Occupied' ? 'selected' : '' }}>Occupied</option>
              <option value="Booked" {{ old('status', $meja->status) == 'Booked' ? 'selected' : '' }}>Booked</option>
            </select>
          </div>

          <div class="d-flex flex-wrap gap-2 justify-content-end mt-4">
            <a href="{{ route('meja.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn-custom btn-custom-primary">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection
