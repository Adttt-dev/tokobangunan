@extends('layouts.shop')

@section('title', 'Katalog')

@section('content')
    <section class="shop-hero">
        <p>Toko bahan bangunan terpercaya</p>
        <h1>Belanja kebutuhan proyek tanpa ribet.</h1>
        <span>Pilih barang, masukkan keranjang, lalu pesan untuk diambil dan dibayar di toko.</span>
        @if($contact && ($contact->whatsapp || $contact->phone || $contact->address))
            <div class="shop-contact-strip">
                @if($contact->whatsapp)<a href="https://wa.me/{{ preg_replace('/\D+/', '', $contact->whatsapp) }}" target="_blank">WhatsApp: {{ $contact->whatsapp }}</a>@endif
                @if($contact->phone)<a href="tel:{{ $contact->phone }}">Tel: {{ $contact->phone }}</a>@endif
                @if($contact->address)<span>{{ $contact->address }}</span>@endif
            </div>
        @endif
    </section>

    <form class="shop-filters">
        <input name="search" value="{{ request('search') }}" placeholder="Cari semen, cat, besi, perkakas...">
        <select name="category"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>@endforeach</select>
        <button>Cari Produk</button>
    </form>

    <section class="shop-grid">
        @forelse($products as $product)
            <article class="shop-product"><div class="shop-product-image">@if($product->image)<img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">@else<span>UB</span>@endif</div><div class="shop-product-body"><small>{{ $product->category?->name ?? 'Produk Toko' }}</small><h2>{{ $product->name }}</h2><strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong><p class="stock-indicator {{ $product->stock < 1 ? 'stock-empty' : ($product->stock <= 5 ? 'stock-low' : '') }}">Stok tersedia: {{ $product->stock }} {{ $product->unit }}</p><form method="post" action="{{ route('shop.cart.add', $product) }}">@csrf<div class="catalog-cart-action"><label class="sr-only" for="quantity-{{ $product->id }}">Jumlah {{ $product->name }}</label><input id="quantity-{{ $product->id }}" type="number" name="quantity" min="1" max="{{ $product->stock }}" value="1" @disabled($product->stock < 1)><button @disabled($product->stock < 1)>{{ $product->stock > 0 ? 'Tambah' : 'Stok Habis' }}</button></div></form></div></article>
        @empty
            <div class="shop-empty"><b>Produk belum tersedia.</b><p>Coba pilih kategori lain atau hubungi toko.</p></div>
        @endforelse
    </section>
    {{ $products->links() }}
@endsection
