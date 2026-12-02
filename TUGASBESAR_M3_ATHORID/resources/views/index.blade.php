<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff & Pegawai - Restoran</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">

    <!-- Bootstrap 5 & Icons dari folder public/assets -->
    <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
</head>
<body class="bg-light">

    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <aside class="bg-white border-end" style="width: 250px; min-height: 100vh;">
            <div class="p-3 border-bottom d-flex align-items-center gap-2">
                <i class="bi bi-shop fs-4 text-primary"></i>
                <span class="fw-bold fs-5">RestoAdmin</span>
            </div>
            <div class="p-3">
                <small class="text-uppercase text-muted fw-semibold d-block mb-2" style="font-size: 0.75rem;">Menu Utama</small>
                <ul class="nav flex-column gap-1">
                    <li class="nav-item">
                        <a href="{{ url('/') }}" class="nav-link active bg-primary text-white rounded d-flex align-items-center gap-2">
                            <i class="bi bi-people-fill"></i>
                            <span>Data Pegawai</span>
                        </a>
                    </li>
                </ul>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-grow-1 d-flex flex-column">
            <!-- Top Navbar -->
            <header class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4 py-3">
                <div class="container-fluid p-0">
                    <div>
                        <h5 class="mb-0 fw-bold">Data Pegawai Restoran</h5>
                        <small class="text-muted">Pengelolaan data Chef, Waiter, dan Kasir</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <img src="{{ asset('assets/images/avatar.png') }}" alt="Admin" class="rounded-circle" width="36" height="36" onerror="this.style.display='none'">
                        <span class="fw-medium small">Admin Restoran</span>
                    </div>
                </div>
            </header>

            <!-- Content Body -->
            <main class="p-4 flex-grow-1">
                <div class="container-fluid p-0">

                    <!-- Alert Notifikasi Sukses -->
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Alert Notifikasi Error Validasi -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                            <div class="fw-bold mb-1">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>Terjadi kesalahan input:
                            </div>
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Card 1: Form Tambah Data Pegawai -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="mb-0 fw-bold text-primary">
                                <i class="bi bi-person-plus-fill me-2"></i>Tambah Data Pegawai
                            </h6>
                        </div>
                        <div class="card-body p-4">
                            <form method="POST" action="{{ route('pegawai.store') }}">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="nama_pegawai" class="form-label fw-medium">Nama Pegawai <span class="text-danger">*</span></label>
                                        <input type="text" id="nama_pegawai" name="nama_pegawai" class="form-control @error('nama_pegawai') is-invalid @enderror" value="{{ old('nama_pegawai') }}" placeholder="Masukkan nama pegawai" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="nomor_kontak" class="form-label fw-medium">Nomor Kontak <span class="text-danger">*</span></label>
                                        <input type="tel" id="nomor_kontak" name="nomor_kontak" class="form-control @error('nomor_kontak') is-invalid @enderror" value="{{ old('nomor_kontak') }}" placeholder="Masukkan nomor kontak (cth: 0812...)" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="jabatan" class="form-label fw-medium">Jabatan <span class="text-danger">*</span></label>
                                        <select id="jabatan" name="jabatan" class="form-select @error('jabatan') is-invalid @enderror" required>
                                            <option value="">-- Pilih Jabatan --</option>
                                            <option value="Chef" {{ old('jabatan') == 'Chef' ? 'selected' : '' }}>Chef</option>
                                            <option value="Waiter" {{ old('jabatan') == 'Waiter' ? 'selected' : '' }}>Waiter</option>
                                            <option value="Kasir" {{ old('jabatan') == 'Kasir' ? 'selected' : '' }}>Kasir</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="status" class="form-label fw-medium">Status <span class="text-danger">*</span></label>
                                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                            <option value="">-- Pilih Status --</option>
                                            <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                            <option value="Tidak Aktif" {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mt-4 d-flex gap-2">
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="bi bi-save me-1"></i> Tambah Pegawai
                                    </button>
                                    <button type="reset" class="btn btn-outline-secondary px-4">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Card 2: Tabel Daftar Pegawai -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-bold text-dark">
                                <i class="bi bi-table me-2 text-primary"></i>Daftar Pegawai
                            </h6>
                            <span class="badge bg-primary-subtle text-primary rounded-pill">
                                Total: {{ count($pegawai) }} Pegawai
                            </span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4" style="width: 60px;">No</th>
                                            <th>Nama Pegawai</th>
                                            <th>Nomor Kontak</th>
                                            <th>Jabatan</th>
                                            <th>Status</th>
                                            <th class="text-center pe-4" style="width: 180px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($pegawai as $no => $data)
                                            <tr>
                                                <td class="ps-4 fw-medium">{{ $no + 1 }}</td>
                                                <td class="fw-semibold text-dark">{{ $data->nama_pegawai }}</td>
                                                <td>{{ $data->nomor_kontak }}</td>
                                                <td>
                                                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1">
                                                        {{ $data->jabatan }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if ($data->status == 'Aktif')
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                                            <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>Aktif
                                                        </span>
                                                    @else
                                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                                                            <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>Tidak Aktif
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="text-center pe-4">
                                                    <div class="d-inline-flex gap-1">
                                                        <a href="{{ route('pegawai.edit', $data->id) }}" class="btn btn-sm btn-warning text-dark">
                                                            <i class="bi bi-pencil-square"></i> Edit
                                                        </a>
                                                        <form action="{{ route('pegawai.destroy', $data->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data pegawai ini?')">
                                                                <i class="bi bi-trash"></i> Hapus
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-5 text-muted">
                                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                                    Belum ada data pegawai.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </main>

            <!-- Footer -->
            <footer class="bg-white border-top py-3 px-4 text-center text-muted small">
                &copy; 2026 Manajemen Pegawai Restoran. All rights reserved.
            </footer>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>