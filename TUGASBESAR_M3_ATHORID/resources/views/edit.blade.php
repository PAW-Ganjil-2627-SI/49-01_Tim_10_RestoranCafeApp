<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pegawai - Restoran</title>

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
                        <h5 class="mb-0 fw-bold">Edit Data Pegawai</h5>
                        <small class="text-muted">Perbarui informasi data Chef, Waiter, atau Kasir</small>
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

                    <!-- Breadcrumb Navigasi -->
                    <nav aria-label="breadcrumb" class="mb-3">
                        <ol class="breadcrumb small">
                            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Data Pegawai</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Pegawai</li>
                        </ol>
                    </nav>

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

                    <!-- Card Form Edit Data Pegawai -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-bold text-primary">
                                <i class="bi bi-pencil-square me-2"></i>Form Edit Data Pegawai
                            </h6>
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                ID Pegawai: #{{ $pegawai->id }}
                            </span>
                        </div>
                        <div class="card-body p-4">
                            <p class="text-muted small mb-4">Silakan ubah data pegawai di bawah ini, lalu klik tombol <strong>Simpan Perubahan</strong>.</p>

                            <form method="POST" action="{{ route('pegawai.update', $pegawai->id) }}">
                                @csrf
                                @method('PUT')

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="nama_pegawai" class="form-label fw-medium">Nama Pegawai <span class="text-danger">*</span></label>
                                        <input type="text" id="nama_pegawai" name="nama_pegawai" class="form-control @error('nama_pegawai') is-invalid @enderror" value="{{ old('nama_pegawai', $pegawai->nama_pegawai) }}" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="nomor_kontak" class="form-label fw-medium">Nomor Kontak <span class="text-danger">*</span></label>
                                        <input type="tel" id="nomor_kontak" name="nomor_kontak" class="form-control @error('nomor_kontak') is-invalid @enderror" value="{{ old('nomor_kontak', $pegawai->nomor_kontak) }}" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="jabatan" class="form-label fw-medium">Jabatan <span class="text-danger">*</span></label>
                                        <select id="jabatan" name="jabatan" class="form-select @error('jabatan') is-invalid @enderror" required>
                                            <option value="Chef" {{ old('jabatan', $pegawai->jabatan) == 'Chef' ? 'selected' : '' }}>Chef</option>
                                            <option value="Waiter" {{ old('jabatan', $pegawai->jabatan) == 'Waiter' ? 'selected' : '' }}>Waiter</option>
                                            <option value="Kasir" {{ old('jabatan', $pegawai->jabatan) == 'Kasir' ? 'selected' : '' }}>Kasir</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="status" class="form-label fw-medium">Status <span class="text-danger">*</span></label>
                                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                            <option value="Aktif" {{ old('status', $pegawai->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                            <option value="Tidak Aktif" {{ old('status', $pegawai->status) == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mt-4 d-flex gap-2">
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                                    </button>
                                    <a href="{{ url('/') }}" class="btn btn-outline-secondary px-4">
                                        <i class="bi bi-arrow-left me-1"></i> Kembali
                                    </a>
                                </div>
                            </form>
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