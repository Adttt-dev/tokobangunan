<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') | Usaha Bersama 2</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar" id="adminSidebar">
            <button type="button" class="admin-sidebar-close" id="adminSidebarClose" aria-label="Tutup menu">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12" /></svg>
            </button>
            <a class="brand" href="{{ route('admin.dashboard') }}">
                <span class="brand-mark">
                    @if ($storeProfile?->logo)
                        <img src="{{ asset('storage/' . $storeProfile->logo) }}" alt="Logo {{ $storeProfile->name }}">
                    @else
                        {{ strtoupper(mb_substr($storeProfile?->name ?: 'UB', 0, 2)) }}
                    @endif
                </span>
                <span>
                    <b>{{ $storeProfile?->name ?: 'USAHA BERSAMA' }}</b>
                    <small>ADMIN PANEL</small>
                </span>
            </a>

            <p class="nav-label">MENU UTAMA</p>

            <nav>
                <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V10Z"/>
                        <path d="M9 21v-7h6v7"/>
                    </svg>
                    Dashboard
                </a>
                <a class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m4 7 8-4 8 4-8 4-8-4Z"/>
                        <path d="m4 12 8 4 8-4M4 17l8 4 8-4"/>
                    </svg>
                    Kategori
                </a>
                <a class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m4 7 8-4 8 4-8 4-8-4Z"/>
                        <path d="m4 12 8 4 8-4M4 17l8 4 8-4"/>
                    </svg>
                    Produk
                </a>
                <a class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 3h14v18H5z"/>
                        <path d="M8 7h8M8 11h8M8 15h4"/>
                    </svg>
                    Pesanan
                    @if ($pendingOrderNotificationCount > 0)<span class="admin-nav-badge">{{ $pendingOrderNotificationCount }}</span>@endif
                </a>
                <a class="{{ request()->routeIs('admin.contact.*') ? 'active' : '' }}" href="{{ route('admin.contact.edit') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 4h4l2 5-2.5 2c1.5 3 3.5 5 6.5 6.5l2-2.5 5 2v4c0 1-1 1-2 1C10 22 2 14 2 6c0-1 1-2 3-2Z"/>
                    </svg>
                    Kontak
                </a>
            </nav>

            <form class="sidebar-logout" action="{{ route('admin.logout') }}" method="post">
                @csrf
                <button type="submit">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M10 5H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h5"/>
                        <path d="m14 16 4-4-4-4M18 12H8"/>
                    </svg>
                    Keluar
                </button>
            </form>
        </aside>

        <div class="admin-sidebar-backdrop" id="adminSidebarBackdrop" aria-hidden="true"></div>

        <section class="admin-main">
            <header class="topbar">
                <div class="topbar-left">
                    <button type="button" class="admin-menu-toggle" id="adminMenuToggle" aria-label="Buka menu" aria-controls="adminSidebar" aria-expanded="false">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" /></svg>
                    </button>
                    <div>
                        <p>Panel pengelolaan</p>
                        <h1>@yield('page-title', 'Dashboard')</h1>
                    </div>
                </div>
                <details class="user-menu">
                    <summary><span>AD</span> Administrator</summary>
                    <form action="{{ route('admin.logout') }}" method="post">
                        @csrf
                        <button>Keluar</button>
                    </form>
                </details>
            </header>

            <main class="content">
                @if(session('success'))
                    <div class="flash">{{ session('success') }}</div>
                @endif
                @yield('content')
            </main>
        </section>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('adminSidebar');
            const toggle = document.getElementById('adminMenuToggle');
            const close = document.getElementById('adminSidebarClose');
            const backdrop = document.getElementById('adminSidebarBackdrop');

            if (!sidebar || !toggle) return;

            const openMenu = () => {
                sidebar.classList.add('is-open');
                backdrop?.classList.add('is-open');
                document.body.classList.add('admin-drawer-open');
                toggle.setAttribute('aria-expanded', 'true');
            };

            const closeMenu = () => {
                sidebar.classList.remove('is-open');
                backdrop?.classList.remove('is-open');
                document.body.classList.remove('admin-drawer-open');
                toggle.setAttribute('aria-expanded', 'false');
            };

            toggle.addEventListener('click', openMenu);
            close?.addEventListener('click', closeMenu);
            backdrop?.addEventListener('click', closeMenu);
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') closeMenu();
            });
            window.addEventListener('resize', function () {
                if (window.innerWidth > 820) closeMenu();
            });
            sidebar.querySelectorAll('nav a').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.matchMedia('(max-width: 820px)').matches) closeMenu();
                });
            });
        })();
    </script>
</body>
</html>
