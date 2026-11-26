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
        <a class="shop-brand" href="{{ route('shop.catalog') }}">
            @if ($storeProfile?->logo)
                <img src="{{ asset('storage/' . $storeProfile->logo) }}" alt="Logo {{ $storeProfile->name }}">
            @else
                <span>{{ strtoupper(mb_substr($storeProfile?->name ?: 'UB', 0, 2)) }}</span>
            @endif
            {{ $storeProfile?->name ?: 'USAHA BERSAMA 2' }}
        </a>
        <nav class="shop-nav">
            {{-- Katalog --}}
            <a class="shop-nav-icon" href="{{ route('shop.catalog') }}" aria-label="Katalog" data-tip="Katalog">
                <svg class="ub-ico" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m2 7 4.2-4.2a1 1 0 0 1 .7-.3h10.2a1 1 0 0 1 .7.3L22 7" />
                    <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" />
                    <path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4" />
                    <path d="M2 7h20" />
                    <path d="M22 7v3a2 2 0 0 1-2 2a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7" />
                </svg>
            </a>

            {{-- Keranjang --}}
            <a class="shop-nav-icon" href="{{ route('shop.cart') }}" aria-label="Keranjang" data-tip="Keranjang">
                <svg class="ub-ico" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="8" cy="21" r="1" />
                    <circle cx="19" cy="21" r="1" />
                    <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                </svg>
                @php($cartCount = count(session('cart', [])))
                @if ($cartCount > 0)
                    <i>{{ $cartCount }}</i>
                @endif
            </a>

            @auth
                {{-- Pesanan Saya --}}
                <a class="shop-nav-icon" href="{{ route('shop.orders.index') }}" aria-label="Pesanan Saya"
                    data-tip="Pesanan Saya">
                    <svg class="ub-ico" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                        <path d="M12 22V12" />
                        <path d="m3.3 7 8.7 5 8.7-5" />
                        <path d="m7.5 4.27 9 5.15" />
                    </svg>
                </a>

                <form class="shop-nav-logout" method="post" action="{{ route('shop.logout') }}">
                    @csrf
                    <button class="shop-nav-icon" type="submit" aria-label="Keluar" data-tip="Keluar">
                        <svg class="ub-ico" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M10 5H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h5" />
                            <path d="m14 16 4-4-4-4M18 12H8" />
                        </svg>
                    </button>
                </form>
            @else
                {{-- Masuk --}}
                <a class="shop-nav-icon" href="{{ route('login') }}" aria-label="Masuk" data-tip="Masuk">
                    <svg class="ub-ico" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                        <path d="m10 17 5-5-5-5" />
                        <path d="M15 12H3" />
                    </svg>
                </a>
                <a class="shop-nav-btn" href="{{ route('shop.register') }}">Daftar</a>
            @endauth
        </nav>
    </header>

    <main class="shop-content">
        @if (session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="shop-error">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
</body>

</html>