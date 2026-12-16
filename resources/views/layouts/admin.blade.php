<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Portal - Jamu Kita')</title>

    <!-- Google Fonts: Playfair Display & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom Theme CSS -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body>
    <div class="d-flex flex-column flex-lg-row jk-admin-shell">
        {{-- Sidebar Kiri (Sesuai Mockup) --}}
        <aside class="jk-admin-sidebar">
            <div>
                <a href="{{ route('admin.products') }}" class="d-flex align-items-center gap-2 text-decoration-none mb-4 px-1">
                    <img
                        src="{{ asset('images/logo projek ppl .jpeg') }}"
                        alt="Logo Jamu Kita"
                        class="jk-brand-logo"
                        style="width: 40px; height: 40px; border-color: rgba(255, 255, 255, 0.25);"
                    >
                    <div class="d-flex flex-column">
                        <span class="font-serif fw-bold fs-5 text-white lh-1">Jamu Kita</span>
                        <span style="font-size: 0.62rem; letter-spacing: 0.08em; color: rgba(255, 250, 244, 0.65); font-weight: 700;">
                            ADMIN PORTAL
                        </span>
                    </div>
                </a>

                <div class="jk-admin-section-label">Manajemen Toko</div>

                <nav class="d-flex flex-row flex-lg-column gap-2 flex-wrap">
                    <a href="{{ route('admin.products') }}" class="jk-admin-nav-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
                        <i class="bi bi-shop"></i>
                        <span>Produk</span>
                    </a>
                    <a href="{{ route('admin.orders') }}" class="jk-admin-nav-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
                        <i class="bi bi-receipt"></i>
                        <span>Pesanan</span>
                    </a>
                </nav>
            </div>

            <div class="jk-admin-user-box mt-4 d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2 overflow-hidden">
                    <div
                        class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0"
                        style="width: 34px; height: 34px; background-color: #d83f1d; font-size: 0.85rem;"
                    >
                        <i class="bi bi-person"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div class="small fw-bold text-white text-truncate">
                            {{ Auth::user()->name ?? 'Admin Jamu Kita' }}
                        </div>
                        <div class="text-truncate" style="font-size: 0.7rem; color: rgba(255, 250, 244, 0.6);">
                            Pengelola Toko
                        </div>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm border-0 p-1" style="color: rgba(255, 250, 244, 0.75);" title="Keluar">
                        <i class="bi bi-box-arrow-right fs-6"></i>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area Kanan: Topbar + Konten --}}
        <div class="jk-admin-content-wrap">
            <header class="jk-admin-topbar d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <span class="font-serif fw-bold fs-5" style="color: var(--jk-text);">
                        @yield('topbar-title', 'Katalog & Manajemen Produk')
                    </span>
                    <span class="jk-admin-status-pill d-inline-flex align-items-center gap-1">
                        <span class="d-inline-block rounded-circle" style="width: 7px; height: 7px; background-color: #b47b2b;"></span>
                        Toko Buka &bull; Jam Operasional Aktif
                    </span>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('home') }}" class="jk-link-primary small d-inline-flex align-items-center gap-1">
                        <span>Lihat Toko Publik</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                    <div
                        class="rounded-circle d-flex align-items-center justify-content-center text-white"
                        style="width: 32px; height: 32px; background-color: var(--jk-primary); font-size: 0.85rem;"
                    >
                        <i class="bi bi-person"></i>
                    </div>
                </div>
            </header>

            <main class="jk-admin-main">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
