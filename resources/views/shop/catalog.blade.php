@extends('layouts.shop')

@section('title', 'Katalog')

@section('content')
    <section class="red-hero">
        <div class="red-hero-copy">
            <span class="red-pill"><span class="material-symbols-outlined">verified_user</span>Toko bahan bangunan terpercaya</span>
            <h1>Belanja kebutuhan proyek <em>tanpa ribet.</em></h1>
            <p>Pilih barang, masukkan keranjang, lalu pesan untuk diambil dan dibayar langsung di toko.</p>
            <div class="red-hero-actions"><a class="red-primary" href="#katalog-grid">Lihat Katalog <span class="material-symbols-outlined">arrow_downward</span></a>@if($contact?->whatsapp)<a class="red-dark-button" href="https://wa.me/{{ preg_replace('/\D+/', '', $contact->whatsapp) }}" target="_blank" rel="noopener"><span class="material-symbols-outlined">chat</span>Hubungi via WhatsApp</a>@endif</div>
            @if ($contact && ($contact->phone || $contact->address))<div class="red-contact">@if($contact->phone)<span><span class="material-symbols-outlined">call</span>{{ $contact->phone }}</span>@endif @if($contact->address)<span><span class="material-symbols-outlined">location_on</span>{{ $contact->address }}</span>@endif</div>@endif
        </div>
    </section>

    <section class="red-search">
        <form>
            @if ($activeCategory)<input type="hidden" name="category" value="{{ $activeCategory->slug }}">@endif
            <label><span class="material-symbols-outlined">search</span><input name="search" value="{{ request('search') }}" placeholder="Cari semen, cat, besi, perkakas..."></label>
            <button class="red-primary"><span class="material-symbols-outlined">search</span>Cari Produk</button>
        </form>
        @if ($categories->isNotEmpty())
            <div class="red-cat-strip" role="tablist" aria-label="Filter kategori">
                <a class="red-cat {{ $activeCategory ? '' : 'is-active' }}" href="{{ route('shop.catalog', array_filter(['search' => request('search')])) }}"><span class="material-symbols-outlined">apps</span>Semua</a>
                @foreach ($categories as $category)
                    <a class="red-cat {{ $activeCategory?->id === $category->id ? 'is-active' : '' }}" href="{{ route('shop.catalog', array_filter(['category' => $category->slug, 'search' => request('search')])) }}">{{ $category->name }} <small>{{ $category->products_count }}</small></a>
                @endforeach
            </div>
        @endif
    </section>

    <section id="katalog-grid" class="red-products"><header><div><h2>{{ $activeCategory ? $activeCategory->name : 'Produk Tersedia' }}</h2><p>Harga toko terbaru &mdash; siap diambil di hari yang sama</p></div></header><div class="red-product-grid">
        @forelse ($products as $product)
            <article class="red-product {{ $product->stock < 1 ? 'is-out' : '' }}">
                <a class="red-product-image" href="{{ route('shop.product.show', $product) }}">@if ($product->image)<img src="{{ asset('media/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy">@else<span>UB</span>@endif</a>
                <div class="red-product-body">
                    <span class="red-stock {{ $product->stock < 1 ? 'empty' : ($product->stock <= 5 ? 'low' : '') }}"><i></i>{{ $product->stock < 1 ? 'Stok habis' : ($product->stock <= 5 ? 'Stok menipis' : 'Stok tersedia') }} &middot; {{ $product->stock }} {{ $product->unit }}</span>
                    @if ($product->category_name)<span class="red-cat-badge">{{ $product->category_name }}</span>@endif
                    <h3><a href="{{ route('shop.product.show', $product) }}">{{ $product->name }}</a></h3>
                    <p class="red-product-meta">@if ($product->brand){{ $product->brand }}@endif @if ($product->brand && $product->specification) &middot; @endif @if ($product->specification){{ $product->specification }}@endif @if (! $product->brand && ! $product->specification){{ $product->unit }}@endif</p>
                    <p>Harga per {{ $product->unit }}</p>
                    <strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                </div>
                <form method="post" action="{{ route('shop.cart.add', $product) }}" class="red-buy">@csrf<label class="sr-only" for="quantity-{{ $product->id }}">Jumlah {{ $product->name }}</label><input id="quantity-{{ $product->id }}" type="number" name="quantity" min="1" max="{{ $product->stock }}" value="1" @disabled($product->stock < 1)><button @disabled($product->stock < 1)>{{ $product->stock > 0 ? '+ Keranjang' : 'Stok Habis' }}</button></form>
            </article>
        @empty
            <div class="red-empty"><span class="material-symbols-outlined">inventory_2</span><h2>Produk belum tersedia.</h2><p>Coba cari produk lain atau hubungi toko.</p></div>
        @endforelse
    </div></section>
    <section class="red-trust"><article><span class="material-symbols-outlined">inventory</span><div><h3>Produk lengkap</h3><p>Semen, cat, besi, atap, pipa, hingga perkakas proyek tersedia.</p></div></article><article><span class="material-symbols-outlined">storefront</span><div><h3>Ambil di toko</h3><p>Pesan dulu dari HP, ambil barang kapan saja tanpa antre lama.</p></div></article><article><span class="material-symbols-outlined">payments</span><div><h3>Bayar di toko</h3><p>Tanpa bayar di muka. Cek kondisi barang dulu baru bayar di kasir.</p></div></article></section>
    <div class="red-pagination">{{ $products->links() }}</div>
@endsection
