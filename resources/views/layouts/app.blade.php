<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Restoran & Cafe')</title>

  <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.ico') }}">
  <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap-icons/bootstrap-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
  @stack('styles')
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar-wrapper" id="sidebar">
    <a href="{{ route('menu.index') }}" class="sidebar-brand">
      <i class="bi bi-asterisk"></i>
      <span>RestoAdmin</span>
    </a>

    <div class="flex-grow-1 overflow-y-auto">
      <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Modul Utama</div>
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item">
            <a href="{{ route('menu.index') }}" class="sidebar-menu-link {{ request()->routeIs('menu.*') ? 'active' : '' }}">
              <i class="bi bi-book-half"></i>
              <span>Buku Menu</span>
            </a>
          </li>
          <li class="sidebar-menu-item">
            <a href="{{ route('meja.index') }}" class="sidebar-menu-link {{ request()->routeIs('meja.*') ? 'active' : '' }}">
              <i class="bi bi-table"></i>
              <span>Master Meja &amp; Area</span>
            </a>
          </li>
          <li class="sidebar-menu-item">
            <a href="{{ route('pegawai.index') }}" class="sidebar-menu-link {{ request()->routeIs('pegawai.*') ? 'active' : '' }}">
              <i class="bi bi-people-fill"></i>
              <span>Staff &amp; Pegawai</span>
            </a>
          </li>
        </ul>
      </div>
    </div>

    @auth
      <div class="sidebar-profile">
        <img src="{{ asset('assets/images/avatar.png') }}" alt="{{ auth()->user()->name }}" class="sidebar-profile-img">
        <div class="sidebar-profile-info">
          <div class="sidebar-profile-name">{{ auth()->user()->name }}</div>
          <div class="sidebar-profile-email">{{ auth()->user()->role }}</div>
        </div>
      </div>
    @endauth
  </div>

  <!-- Main Wrapper -->
  <div class="main-wrapper">
    <header class="navbar-custom">
      <div class="navbar-left">
        <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
          id="desktop-sidebar-toggle" aria-label="Minimize Sidebar">
          <i class="bi bi-chevron-bar-left"></i>
        </button>
        <button class="sidebar-toggle-btn me-2" id="sidebar-toggle" aria-label="Toggle Navigation">
          <i class="bi bi-list"></i>
        </button>
        <span class="fw-semibold text-muted-green d-none d-sm-inline">Sistem Informasi Restoran &amp; Cafe</span>
      </div>

      <div class="navbar-actions">
        <button class="navbar-action-btn me-1" aria-label="Toggle Fullscreen" id="btn-fullscreen" type="button">
          <i class="bi bi-arrows-fullscreen"></i>
        </button>

        @auth
          <div class="dropdown ms-2">
            <button class="navbar-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
              aria-expanded="false" id="profile-dropdown">
              <img src="{{ asset('assets/images/avatar.png') }}" alt="Profile" class="navbar-profile-img">
              <span class="navbar-profile-name d-none d-md-inline">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
              <i class="bi bi-chevron-down navbar-profile-caret"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile" aria-labelledby="profile-dropdown">
              <li class="dropdown-header">{{ auth()->user()->email }}</li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form method="post" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="dropdown-item text-danger">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                  </button>
                </form>
              </li>
            </ul>
          </div>

          <form method="post" action="{{ route('logout') }}" class="ms-2">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm">
              <i class="bi bi-box-arrow-right"></i> Keluar
            </button>
          </form>
        @endauth
      </div>
    </header>

    <main class="p-3 p-md-4">
      @yield('content')
    </main>
  </div>

  <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/js/dashboard.js') }}"></script>
  @stack('scripts')
</body>
</html>
