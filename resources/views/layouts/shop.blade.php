<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Belanja') | Usaha Bersama 2</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="shop-body">
    <header class="shop-header">
        <a class="shop-brand" href="{{ route('shop.catalog') }}"><span>UB</span> USAHA BERSAMA 2</a>
        <nav class="shop-nav">
            <a class="shop-nav-icon" href="{{ route('shop.catalog') }}" aria-label="Katalog" data-tip="Katalog"><span>⌂</span></a>
            <a class="shop-nav-icon" href="{{ route('shop.cart') }}" aria-label="Keranjang" data-tip="Keranjang"><span>🛒</span><i>{{ count(session('cart', [])) }}</i></a>
            @auth
                <a class="shop-nav-icon" href="{{ route('shop.orders.index') }}" aria-label="Pesanan Saya" data-tip="Pesanan Saya"><span>▤</span></a>
                <a class="shop-nav-icon" href="{{ route('shop.profile.edit') }}" aria-label="Profil" data-tip="Profil">
                    @if(auth()->user()->avatar)<img src="{{ asset('storage/'.auth()->user()->avatar) }}" alt="Profil">@else<span>☺</span>@endif
                </a>
            @else
                <a class="shop-nav-icon" href="{{ route('login') }}" aria-label="Masuk" data-tip="Masuk"><span>↪</span></a>
                <a class="shop-nav-btn" href="{{ route('shop.register') }}">Daftar</a>
            @endauth
        </nav>
    </header>

    <main class="shop-content">
        @if(session('success'))<div class="flash">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="shop-error">{{ session('error') }}</div>@endif
        @yield('content')
    </main>
</body>
</html>
