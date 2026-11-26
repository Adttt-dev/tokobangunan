@extends('layouts.shop')

@section('title', 'Katalog')

@section('content')
    <section class="sx-hero">
        <span class="sx-hero-tag">
            <svg class="ic ic-sm" viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="m9 12 2 2 4-4"/></svg>
            Toko bahan bangunan terpercaya
        </span>
        <h1>Belanja kebutuhan proyek tanpa ribet.</h1>
        <p>Pilih barang, masukkan keranjang, lalu pesan untuk diambil dan dibayar di toko.</p>

        <div class="sx-perks">
            <div class="sx-perk">
                <span><svg class="ic" viewBox="0 0 24 24"><path d="M21 8l-9-5-9 5 9 5z"/><path d="M3 8v8l9 5 9-5V8"/><path d="M12 13v8"/></svg></span>
                <div><b>Produk lengkap</b><small>Semen, cat, besi, perkakas</small></div>
            </div>
            <div class="sx-perk">
                <span><svg class="ic" viewBox="0 0 24 24"><path d="M3 9l1.5-5h15L21 9"/><path d="M4 9v11h16V9"/><path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/><path d="M10 20v-6h4v6"/></svg></span>
                <div><b>Ambil di toko</b><small>Pesan dulu, ambil kapan saja</small></div>
            </div>
            <div class="sx-perk">
                <span><svg class="ic" viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18"/></svg></span>
                <div><b>Bayar di toko</b><small>Tanpa bayar di muka</small></div>
            </div>
        </div>

        @if ($contact && ($contact->whatsapp || $contact->phone || $contact->address))
            <div class="sx-contact">
                @if ($contact->whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', $contact->whatsapp) }}" target="_blank" rel="noopener">
                        <svg class="ic ic-sm" viewBox="0 0 24 24"><path d="M21 12a8 8 0 0 1-11.7 7L3 21l2-5.2A8 8 0 1 1 21 12z"/></svg>
                        WhatsApp: {{ $contact->whatsapp }}
                    </a>
                @endif
                @if ($contact->phone)
                    <a href="tel:{{ $contact->phone }}">
                        <svg class="ic ic-sm" viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
                        Tel: {{ $contact->phone }}
                    </a>
                @endif
                @if ($contact->address)
                    <span>
                        <svg class="ic ic-sm" viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        {{ $contact->address }}
                    </span>
                @endif
            </div>
        @endif
    </section>

    <form class="sx-filters">
        <label class="sx-field">
            <span class="sr-only">Cari produk</span>
            <svg class="ic" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            <input name="search" value="{{ request('search') }}" placeholder="Cari semen, cat, besi, perkakas...">
        </label>
        <button class="sx-btn">
            <svg class="ic ic-sm" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            Cari Produk
        </button>
    </form>

    <section class="sx-grid">
        @forelse ($products as $product)
            <article class="sx-product {{ $product->stock < 1 ? 'is-out' : '' }}">
                <div class="sx-thumb">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy">
                    @else
                        <span>UB</span>
                    @endif
                    @if ($product->stock < 1)
                        <span class="sx-ribbon empty">Stok habis</span>
                    @elseif ($product->stock <= 5)
                        <span class="sx-ribbon">Stok menipis</span>
                    @endif
                </div>

                <div class="sx-info">
                    <small class="sx-cat">Produk Toko</small>
                    <h2 class="sx-name">{{ $product->name }}</h2>
                    <strong class="sx-price">Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                    <p class="sx-stock {{ $product->stock < 1 ? 'stock-empty' : ($product->stock <= 5 ? 'stock-low' : '') }}">
                        Stok: {{ $product->stock }} {{ $product->unit }}
                    </p>

                    <form method="post" action="{{ route('shop.cart.add', $product) }}" class="sx-buy">
                        @csrf
                        <label class="sr-only" for="quantity-{{ $product->id }}">Jumlah {{ $product->name }}</label>
                        <input id="quantity-{{ $product->id }}" type="number" name="quantity" min="1"
                            max="{{ $product->stock }}" value="1" @disabled($product->stock < 1)>
                        <button class="sx-btn" @disabled($product->stock < 1)>
                            <svg class="ic ic-sm" viewBox="0 0 24 24"><circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/><path d="M2 3h3l2.6 12.4a2 2 0 0 0 2 1.6h8.2a2 2 0 0 0 2-1.5L21.5 8H6"/></svg>
                            {{ $product->stock > 0 ? 'Tambah' : 'Habis' }}
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="sx-empty">
                <div class="sx-empty-ic">
                    <svg class="ic" viewBox="0 0 24 24"><path d="M21 8l-9-5-9 5 9 5z"/><path d="M3 8v8l9 5 9-5V8"/><path d="M12 13v8"/></svg>
                </div>
                <b>Produk belum tersedia.</b>
                <p>Coba cari produk lain atau hubungi toko.</p>
            </div>
        @endforelse
    </section>

    <div class="sx-pagination">{{ $products->links() }}</div>
@endsection