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
                <span class="jk-brand-subtitle">Apotek Herbal Tradisional</span>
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
                        Profil Usaha
                    </a>
                </li>
            </ul>

            <div class="d-flex flex-wrap align-items-center gap-2 gap-lg-3 mt-3 mt-lg-0">
                <a
                    href="{{ route('orders.create') }}"
                    class="jk-cart-btn position-relative text-decoration-none"
                    aria-label="Pesan Jamu"
                    title="Pesan Jamu"
                >
                    <i class="bi bi-bag fs-5"></i>
                    <span class="jk-cart-dot" id="jkCartBadge" aria-hidden="true"></span>
                </a>

                @guest
                    <a
                        href="{{ route('login') }}"
                        class="btn jk-btn-outline-soft btn-sm rounded-pill px-3 py-2 d-inline-flex align-items-center gap-2 text-nowrap"
                    >
                        <i class="bi bi-shield-lock"></i>
                        <span>Login Admin</span>
                    </a>
                @else
                    @if (Auth::user()?->role_id !== null)
                        <a
                            href="{{ route('admin.products') }}"
                            class="btn jk-btn-primary btn-sm rounded-pill px-3 py-2 d-inline-flex align-items-center gap-1 text-nowrap"
                        >
                            <i class="bi bi-speedometer2"></i>
                            <span>Panel Admin</span>
                        </a>
                    @endif

                    <span class="jk-user-name fw-semibold small text-nowrap">
                        {{ Auth::user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                        @csrf
                        <button type="submit" class="btn jk-btn-outline-soft btn-sm rounded-pill px-3">
                            Keluar
                        </button>
                    </form>
                @endguest
            </div>
        </div>
    </div>
</nav>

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
