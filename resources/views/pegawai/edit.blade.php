@extends('layouts.app')

@section('title', 'Edit Data Pegawai - Modul C')

@section('content')
  <div class="page-header">
    <div>
      <h1 class="page-title">Edit Data Pegawai</h1>
      <p class="page-subtitle">Perbarui informasi data Chef, Waiter, atau Kasir.</p>
    </div>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('pegawai.index') }}" class="text-decoration-none text-muted-green">Staff &amp; Pegawai</a></li>
        <li class="breadcrumb-item active text-main" aria-current="page">Edit Pegawai</li>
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
        <h5 class="card-title mb-4">Edit Pegawai #{{ $pegawai->id }}</h5>
        <form method="POST" action="{{ route('pegawai.update', $pegawai->id) }}">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label for="nama_pegawai" class="form-label-custom">Nama Pegawai *</label>
            <input type="text" id="nama_pegawai" name="nama_pegawai" class="form-control-custom"
                   value="{{ old('nama_pegawai', $pegawai->nama_pegawai) }}" required>
          </div>

          <div class="mb-3">
            <label for="nomor_kontak" class="form-label-custom">Nomor Kontak *</label>
            <input type="tel" id="nomor_kontak" name="nomor_kontak" class="form-control-custom"
                   value="{{ old('nomor_kontak', $pegawai->nomor_kontak) }}" required>
          </div>

          <div class="mb-3">
            <label for="jabatan" class="form-label-custom">Jabatan *</label>
            <select id="jabatan" name="jabatan" class="form-select" required>
              <option value="Chef" {{ old('jabatan', $pegawai->jabatan) === 'Chef' ? 'selected' : '' }}>Chef</option>
              <option value="Waiter" {{ old('jabatan', $pegawai->jabatan) === 'Waiter' ? 'selected' : '' }}>Waiter</option>
              <option value="Kasir" {{ old('jabatan', $pegawai->jabatan) === 'Kasir' ? 'selected' : '' }}>Kasir</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="status" class="form-label-custom">Status *</label>
            <select id="status" name="status" class="form-select" required>
              <option value="Aktif" {{ old('status', $pegawai->status) === 'Aktif' ? 'selected' : '' }}>Aktif</option>
              <option value="Tidak Aktif" {{ old('status', $pegawai->status) === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
          </div>

          <div class="d-flex flex-wrap gap-2 justify-content-end mt-4">
            <a href="{{ route('pegawai.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn-custom btn-custom-primary">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection
