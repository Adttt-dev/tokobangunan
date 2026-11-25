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
        <nav>
            <a href="{{ route('shop.catalog') }}">Katalog</a>
            <a href="{{ route('shop.cart') }}">Keranjang ({{ count(session('cart', [])) }})</a>
            @auth
                <a href="{{ route('shop.orders.index') }}">Pesanan Saya</a>
                <form method="post" action="{{ route('shop.logout') }}">@csrf<button>Keluar</button></form>
            @else
                <a href="{{ route('shop.login') }}">Masuk</a>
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
