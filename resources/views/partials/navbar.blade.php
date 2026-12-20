<nav class="navbar navbar-expand-lg jk-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="{{ route('home') }}">
            <img
                src="{{ asset('images/logo projek ppl .jpeg') }}"
                alt="Logo Jamu Kita"
                class="jk-brand-logo"
            >
            <div class="d-flex flex-column">
                <span class="jk-brand-title">Jamu Kita</span>
                @guest
                    <span class="jk-brand-subtitle">Apotek Herbal Tradisional</span>
                @endguest
            </div>
        </a>

        <button
            class="navbar-toggler border-0 shadow-none"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#jkNavbarNav"
            aria-controls="jkNavbarNav"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        @guest
            <div class="collapse navbar-collapse justify-content-end mt-3 mt-lg-0" id="jkNavbarNav">
                <ul class="navbar-nav align-items-lg-center gap-2">
                    <li class="nav-item">
                        <a class="jk-nav-pill d-inline-block" href="{{ route('login') }}#tentang-kami">
                            Tentang Kami
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn jk-btn-primary jk-btn-nav-login" href="{{ route('login') }}#portal-login">
                            Login
                        </a>
                    </li>
                </ul>
            </div>
        @else
            <div class="collapse navbar-collapse mt-3 mt-lg-0" id="jkNavbarNav">
                <ul class="navbar-nav align-items-lg-center gap-2 ms-lg-4 me-auto" id="jkMainNavLinks">
                    <li class="nav-item">
                        <a
                            class="jk-nav-link d-inline-block {{ request()->routeIs('home', 'beranda') ? 'jk-nav-pill-active' : '' }}"
                            href="{{ route('home') }}"
                            data-nav-target="beranda"
                        >
                            Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a
                            class="jk-nav-link d-inline-block"
                            href="{{ route('home') }}#katalog-produk"
                            data-nav-target="katalog-produk"
                        >
                            Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a
                            class="jk-nav-link d-inline-block"
                            href="{{ route('home') }}#tentang-jamu-kita"
                            data-nav-target="tentang-jamu-kita"
                        >
                            Profil / Akun
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                    <a
                        href="{{ route('orders.create') }}"
                        class="jk-cart-btn position-relative text-decoration-none"
                        aria-label="Keranjang Belanja"
                    >
                        <i class="bi bi-bag fs-5"></i>
                        <span class="jk-cart-dot" id="jkCartBadge" aria-hidden="true"></span>
                    </a>

                    <span class="jk-user-name fw-semibold small">
                        {{ Auth::user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn jk-btn-outline-soft btn-sm rounded-pill px-3">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        @endguest
    </div>
</nav>

@auth
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const navLinks = document.querySelectorAll('#jkMainNavLinks .jk-nav-link');
        if (!navLinks.length) {
            return;
        }

        function setActiveNav(target) {
            navLinks.forEach(function (link) {
                const isMatch = link.getAttribute('data-nav-target') === target;
                link.classList.toggle('jk-nav-pill-active', isMatch);
            });
        }

        function syncNavFromHash() {
            const hash = window.location.hash.replace('#', '');
            if (hash === 'katalog-produk' || hash === 'tentang-jamu-kita') {
                setActiveNav(hash);
            }
        }

        navLinks.forEach(function (link) {
            link.addEventListener('click', function () {
                const target = link.getAttribute('data-nav-target');
                if (target) {
                    setActiveNav(target);
                }
            });
        });

        window.addEventListener('hashchange', syncNavFromHash);
        syncNavFromHash();

        const catalogSection = document.getElementById('katalog-produk');
        const aboutSection = document.getElementById('tentang-jamu-kita');

        if (catalogSection && aboutSection) {
            window.addEventListener('scroll', function () {
                const scrollPos = window.scrollY + 140;
                if (scrollPos >= catalogSection.offsetTop) {
                    setActiveNav('katalog-produk');
                } else {
                    setActiveNav('beranda');
                }
            }, { passive: true });
        }
    });
</script>
@endauth
