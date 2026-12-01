<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Reservasi Hotel')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/hotel-ui.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    @auth
    <div class="app-shell">
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- Sidebar Navigation -->
        <aside class="app-sidebar" id="appSidebar" aria-label="Navigasi Utama">
            <div class="sidebar-brand">
                <a class="brand-link" href="{{ route('dashboard') }}">
                    <span class="brand-icon">
                        <i class="bi bi-buildings-fill"></i>
                    </span>
                    <span class="brand-text-wrap">
                        <span class="brand-title">HotelApp</span>
                        <span class="brand-subtitle">Front Desk System</span>
                    </span>
                </a>
                <button type="button" class="sidebar-collapse-btn" id="sidebarCollapseBtn" title="Kecilkan / Perbesar Sidebar">
                    <i class="bi bi-chevron-left"></i>
                </button>
            </div>

            <div class="sidebar-nav-scroll">
                <div class="sidebar-section-label">Utama</div>
                <ul class="sidebar-nav-list">
                    <li>
                        <a class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}" title="Dashboard">
                            <i class="bi bi-grid-1x2-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                </ul>

                <div class="sidebar-section-label">Operasional</div>
                <ul class="sidebar-nav-list">
                    <li>
                        <a class="sidebar-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}" href="{{ route('bookings.index') }}" title="Reservasi">
                            <i class="bi bi-calendar2-check-fill"></i>
                            <span>Reservasi</span>
                        </a>
                    </li>
                    <li>
                        <a class="sidebar-link {{ request()->routeIs('guests.*') ? 'active' : '' }}" href="{{ route('guests.index') }}" title="Data Tamu">
                            <i class="bi bi-people-fill"></i>
                            <span>Data Tamu</span>
                        </a>
                    </li>
                    <li>
                        <a class="sidebar-link {{ request()->routeIs('rooms.*') ? 'active' : '' }}" href="{{ route('rooms.index') }}" title="Daftar Kamar">
                            <i class="bi bi-door-open-fill"></i>
                            <span>Kamar</span>
                        </a>
                    </li>
                </ul>

                @if(auth()->user()->role === 'admin')
                <div class="sidebar-section-label">Administrasi</div>
                <ul class="sidebar-nav-list">
                    <li>
                        <a class="sidebar-link {{ request()->routeIs('room-types.*') ? 'active' : '' }}" href="{{ route('room-types.index') }}" title="Tipe Kamar">
                            <i class="bi bi-tags-fill"></i>
                            <span>Tipe Kamar</span>
                        </a>
                    </li>
                    <li>
                        <a class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}" title="Laporan API">
                            <i class="bi bi-bar-chart-line-fill"></i>
                            <span>Laporan API</span>
                        </a>
                    </li>
                </ul>
                @endif
            </div>

            <div class="sidebar-footer">
                @php
                    $initials = collect(explode(' ', trim(auth()->user()->name)))
                        ->filter()
                        ->take(2)
                        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                        ->implode('') ?: 'U';
                @endphp
                <div class="sidebar-user-card">
                    <div class="user-avatar">{{ $initials }}</div>
                    <div class="user-meta">
                        <div class="user-name">{{ auth()->user()->name }}</div>
                        <span class="user-role-pill">{{ auth()->user()->role }}</span>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout-sidebar" title="Logout">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="app-main">
            <header class="app-topbar">
                <div class="d-flex align-items-center gap-3 min-w-0">
                    <button type="button" class="btn btn-light border d-lg-none px-2 py-1" id="mobileSidebarToggle" aria-label="Buka Menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div class="min-w-0">
                        <h6 class="topbar-title text-truncate">@yield('topbar_title', 'Sistem Reservasi Hotel')</h6>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="topbar-date-chip d-none d-sm-inline-flex">
                        <i class="bi bi-calendar3 text-primary"></i>
                        {{ \Carbon\Carbon::now()->translatedFormat('d M Y') }}
                    </span>
                    @if(!request()->routeIs('bookings.create'))
                    <a href="{{ route('bookings.create') }}" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
                        <i class="bi bi-plus-lg"></i>
                        <span class="d-none d-md-inline">Reservasi Baru</span>
                    </a>
                    @endif
                </div>
            </header>

            <main class="app-content">
                @if(session('success'))
                    <div class="alert alert-success hotel-alert alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                        <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
                        <div class="flex-grow-1">{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger hotel-alert alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0"></i>
                        <div class="flex-grow-1">{{ session('error') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger hotel-alert mb-4" role="alert">
                        <div class="d-flex align-items-center gap-2 fw-bold mb-1">
                            <i class="bi bi-exclamation-octagon-fill"></i>
                            <span>Terdapat kesalahan input:</span>
                        </div>
                        <ul class="mb-0 ps-4 small">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    @else
    <div class="container py-5">
        @yield('content')
    </div>
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const body = document.body;
            const collapseBtn = document.getElementById('sidebarCollapseBtn');
            const mobileToggle = document.getElementById('mobileSidebarToggle');
            const backdrop = document.getElementById('sidebarBackdrop');

            if (window.innerWidth >= 992 && localStorage.getItem('hotelapp_sidebar_collapsed') === '1') {
                body.classList.add('sidebar-collapsed');
            }

            if (collapseBtn) {
                collapseBtn.addEventListener('click', function () {
                    body.classList.toggle('sidebar-collapsed');
                    localStorage.setItem(
                        'hotelapp_sidebar_collapsed',
                        body.classList.contains('sidebar-collapsed') ? '1' : '0'
                    );
                });
            }

            if (mobileToggle) {
                mobileToggle.addEventListener('click', function () {
                    body.classList.toggle('sidebar-mobile-open');
                });
            }

            if (backdrop) {
                backdrop.addEventListener('click', function () {
                    body.classList.remove('sidebar-mobile-open');
                });
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
