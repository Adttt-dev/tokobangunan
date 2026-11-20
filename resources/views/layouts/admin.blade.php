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
        <aside class="admin-sidebar">
            <a class="brand" href="{{ route('admin.dashboard') }}">
                <span class="brand-mark">UB</span>
                <span>
                    <b>USAHA BERSAMA</b>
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
                </a>
                <a class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"/>
                    </svg>
                    Kategori
                </a>
                <a class="{{ request()->routeIs('admin.profile.*') ? 'active' : '' }}" href="{{ route('admin.profile.edit') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21c1-5 4-7 8-7s7 2 8 7"/>
                    </svg>
                    Profil Toko
                </a>
                <a class="{{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}" href="{{ route('admin.gallery.index') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                        <circle cx="8" cy="9" r="1"/>
                        <path d="m4 18 5-5 4 3 3-3 4 5"/>
                    </svg>
                    Galeri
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

        <section class="admin-main">
            <header class="topbar">
                <div>
                    <p>Panel pengelolaan</p>
                    <h1>@yield('page-title', 'Dashboard')</h1>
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
</body>
</html>
