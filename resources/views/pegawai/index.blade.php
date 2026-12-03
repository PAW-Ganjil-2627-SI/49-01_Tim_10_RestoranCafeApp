@extends('layouts.app')

@section('title', 'Staff & Pegawai - Modul C (CRUD)')

@section('content')
  <div class="page-header">
    <div>
      <h1 class="page-title">Staff &amp; Pegawai</h1>
      <p class="page-subtitle">Pengelolaan data Chef, Waiter, dan Kasir restoran.</p>
    </div>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('menu.index') }}" class="text-decoration-none text-muted-green">Home</a></li>
        <li class="breadcrumb-item active text-main" aria-current="page">Staff &amp; Pegawai</li>
      </ol>
    </nav>
  </div>

  @if (session('pesan'))
    <div class="alert {{ session('pesan')['tipe'] === 'gagal' ? 'alert-danger' : 'alert-success' }} alert-dismissible fade show" role="alert">
      {{ session('pesan')['teks'] }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger" role="alert">
      <ul class="mb-0 ps-3">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @if (auth()->user()->isAdmin())
    <div class="card border-light shadow-sm p-4 mb-4">
      <h5 class="card-title mb-3">Tambah Data Pegawai</h5>
      <form method="POST" action="{{ route('pegawai.store') }}">
        @csrf
        <div class="row g-3">
          <div class="col-12 col-md-6">
            <label for="nama_pegawai" class="form-label-custom">Nama Pegawai *</label>
            <input type="text" id="nama_pegawai" name="nama_pegawai" class="form-control-custom"
                   value="{{ old('nama_pegawai') }}" placeholder="Masukkan nama pegawai" required>
          </div>

          <div class="col-12 col-md-6">
            <label for="nomor_kontak" class="form-label-custom">Nomor Kontak *</label>
            <input type="tel" id="nomor_kontak" name="nomor_kontak" class="form-control-custom"
                   value="{{ old('nomor_kontak') }}" placeholder="Contoh: 081234567890" required>
          </div>

          <div class="col-12 col-md-6">
            <label for="jabatan" class="form-label-custom">Jabatan *</label>
            <select id="jabatan" name="jabatan" class="form-select" required>
              <option value="">-- Pilih Jabatan --</option>
              <option value="Chef" {{ old('jabatan') === 'Chef' ? 'selected' : '' }}>Chef</option>
              <option value="Waiter" {{ old('jabatan') === 'Waiter' ? 'selected' : '' }}>Waiter</option>
              <option value="Kasir" {{ old('jabatan') === 'Kasir' ? 'selected' : '' }}>Kasir</option>
            </select>
          </div>

          <div class="col-12 col-md-6">
            <label for="status" class="form-label-custom">Status *</label>
            <select id="status" name="status" class="form-select" required>
              <option value="">-- Pilih Status --</option>
              <option value="Aktif" {{ old('status') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
              <option value="Tidak Aktif" {{ old('status') === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
          </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-3 justify-content-end">
          <button type="reset" class="btn btn-outline-secondary">Reset</button>
          <button type="submit" class="btn-custom btn-custom-primary">+ Tambah Pegawai</button>
        </div>
      </form>
    </div>
  @endif

  <div class="table-card-custom">
    <div class="table-header-control">
      <h5 class="mb-0 fw-semibold">Daftar Pegawai</h5>
      <span class="text-muted small">Total: {{ count($pegawai) }} pegawai</span>
    </div>

    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Pegawai</th>
            <th>Nomor Kontak</th>
            <th>Jabatan</th>
            <th>Status</th>
            @if (auth()->user()->isAdmin())
              <th class="text-center">Aksi</th>
            @endif
          </tr>
        </thead>
        <tbody>
          @forelse ($pegawai as $no => $data)
            <tr>
              <td>{{ $no + 1 }}</td>
              <td class="fw-semibold">{{ $data->nama_pegawai }}</td>
              <td>{{ $data->nomor_kontak }}</td>
              <td>{{ $data->jabatan }}</td>
              <td>
                <span class="badge-table {{ $data->status === 'Aktif' ? 'success' : 'danger' }}">
                  {{ $data->status }}
                </span>
              </td>
              @if (auth()->user()->isAdmin())
                <td>
                  <div class="d-flex justify-content-center gap-1">
                    <a href="{{ route('pegawai.edit', $data->id) }}" class="table-btn-action tombol-ubah-pegawai" title="Edit">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('pegawai.destroy', $data->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin ingin menghapus data pegawai ini?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="table-btn-action delete border-0 bg-transparent" title="Hapus">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              @endif
            </tr>
          @empty
            <tr>
              <td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" class="text-center py-4 text-muted">
                Belum ada data pegawai.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
