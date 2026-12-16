<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Belanja') | Usaha Bersama 2</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="shop-body">
    <div class="shop-shell">
        <header class="shop-header">
            <div class="shop-header-inner">
                <a class="shop-brand" href="{{ route('shop.catalog') }}">
                    @if ($storeProfile?->logo)
                        <img src="{{ asset('storage/' . $storeProfile->logo) }}" alt="Logo {{ $storeProfile->name }}">
                    @else
                        <span>{{ strtoupper(mb_substr($storeProfile?->name ?: 'UB', 0, 2)) }}</span>
                    @endif
                    <b>{{ $storeProfile?->name ?: 'USAHA BERSAMA 2' }}</b>
                </a>
                <nav class="shop-desktop-nav" aria-label="Navigasi Utama">
                    <a class="{{ request()->routeIs('shop.catalog') ? 'is-active' : '' }}" href="{{ route('shop.catalog') }}"><span class="material-symbols-outlined">storefront</span>Katalog</a>
                    <a class="{{ request()->routeIs('shop.cart') ? 'is-active' : '' }}" href="{{ route('shop.cart') }}"><span class="material-symbols-outlined">shopping_cart</span>Keranjang @php($cartCount = count(session('cart', []))) @if ($cartCount > 0)<i>{{ $cartCount }}</i>@endif</a>
                    @auth
                        <a class="{{ request()->routeIs('shop.orders.*') ? 'is-active' : '' }}" href="{{ route('shop.orders.index') }}"><span class="material-symbols-outlined">inventory_2</span>Pesanan @if ($orderStatusNotificationCount > 0)<i>{{ $orderStatusNotificationCount }}</i>@endif</a>
                        <form method="post" action="{{ route('shop.logout') }}">@csrf<button type="submit"><span class="material-symbols-outlined">logout</span>Keluar</button></form>
                    @else
                        <a class="{{ request()->routeIs('login') ? 'is-active' : '' }}" href="{{ route('login') }}"><span class="material-symbols-outlined">login</span>Masuk</a>
                        <a class="shop-register" href="{{ route('shop.register') }}">Daftar</a>
                    @endauth
                </nav>
            </div>
        </header>

        <main class="shop-content">
            @if (session('success'))<div class="shop-flash"><span class="material-symbols-outlined">check_circle</span>{{ session('success') }}</div>@endif
            @if (session('error'))<div class="shop-error"><span class="material-symbols-outlined">error</span>{{ session('error') }}</div>@endif
            @yield('content')
        </main>

        <footer class="shop-footer">
            <div><b><span>UB</span>{{ $storeProfile?->name ?: 'USAHA BERSAMA 2' }}</b>@if($storeProfile?->address)<p>{{ $storeProfile->address }}</p>@endif</div>
            <div>@if($storeProfile?->whatsapp)<a href="https://wa.me/{{ preg_replace('/\D+/', '', $storeProfile->whatsapp) }}">WhatsApp: {{ $storeProfile->whatsapp }}</a>@endif @if($storeProfile?->phone)<a href="tel:{{ $storeProfile->phone }}">Tel: {{ $storeProfile->phone }}</a>@endif</div>
        </footer>

        <nav class="shop-mobile-nav" aria-label="Navigasi Mobile">
            <a class="{{ request()->routeIs('shop.catalog') ? 'is-active' : '' }}" href="{{ route('shop.catalog') }}"><span class="material-symbols-outlined">storefront</span>Katalog</a>
            <a class="{{ request()->routeIs('shop.cart') ? 'is-active' : '' }}" href="{{ route('shop.cart') }}"><span class="material-symbols-outlined">shopping_cart</span>Keranjang</a>
            @auth
                <a class="{{ request()->routeIs('shop.orders.*') ? 'is-active' : '' }}" href="{{ route('shop.orders.index') }}"><span class="material-symbols-outlined">inventory_2</span>Pesanan</a>
                <form method="post" action="{{ route('shop.logout') }}">@csrf<button type="submit"><span class="material-symbols-outlined">logout</span>Keluar</button></form>
            @else
                <a class="{{ request()->routeIs('login') ? 'is-active' : '' }}" href="{{ route('login') }}"><span class="material-symbols-outlined">login</span>Masuk</a>
                <a href="{{ route('shop.register') }}"><span class="material-symbols-outlined">person_add</span>Daftar</a>
            @endauth
        </nav>
    </div>
</body>
</html>
