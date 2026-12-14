@extends('layouts.app')

@section('title', 'Master Meja & Area - Modul B (CRUD)')

@section('content')
  <div class="page-header">
    <div>
      <h1 class="page-title">Master Meja &amp; Area</h1>
      <p class="page-subtitle">Pengelolaan nomor meja, kapasitas kursi, zonasi, dan status.</p>
    </div>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('menu.index') }}" class="text-decoration-none text-muted-green">Home</a></li>
        <li class="breadcrumb-item active text-main" aria-current="page">Master Meja</li>
      </ol>
    </nav>
  </div>

  @if (session('pesan'))
    <div class="alert {{ session('pesan')['tipe'] === 'gagal' ? 'alert-danger' : 'alert-success' }} alert-dismissible fade show" role="alert">
      {{ session('pesan')['teks'] }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <div class="table-card-custom">
    <div class="table-header-control">
      <h5 class="mb-0 fw-semibold">Daftar Meja Restoran</h5>
      @if (auth()->user()->isAdmin())
        <a href="{{ route('meja.create') }}" class="btn-custom btn-custom-primary text-decoration-none">
          <i class="bi bi-plus-lg"></i> Tambah Meja
        </a>
      @endif
    </div>

    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>Nomor Meja</th>
            <th>Kapasitas</th>
            <th>Zonasi</th>
            <th>Status</th>
            @if (auth()->user()->isAdmin())
              <th class="text-center">Aksi</th>
            @endif
          </tr>
        </thead>
        <tbody>
          @forelse ($meja as $row)
            @php
              $badgeClass = match ($row->status) {
                  'Available' => 'badge-table success',
                  'Booked' => 'badge-table warning',
                  default => 'badge-table danger',
              };
            @endphp
            <tr>
              <td class="table-id fw-semibold">{{ $row->nomor }}</td>
              <td class="table-capacity">{{ $row->kapasitas }} Orang</td>
              <td>{{ $row->zonasi }}</td>
              <td><span class="{{ $badgeClass }}">{{ $row->status }}</span></td>
              @if (auth()->user()->isAdmin())
                <td>
                  <div class="d-flex justify-content-center gap-1">
                    <a href="{{ route('meja.edit', $row->id) }}" class="table-btn-action tombol-ubah-meja" title="Ubah">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('meja.destroy', $row->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin hapus meja nomor {{ $row->nomor }}?');">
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
              <td colspan="{{ auth()->user()->isAdmin() ? 5 : 4 }}" class="text-center py-4 text-muted">
                Belum ada data meja.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
