@extends('layouts.shop')

@section('title', 'Katalog')

@section('content')
    <section class="shop-hero">
        <p>Toko bahan bangunan terpercaya</p>
        <h1>Belanja kebutuhan proyek tanpa ribet.</h1>
        <span>Pilih barang, masukkan keranjang, lalu pesan untuk diambil dan dibayar di toko.</span>
    </section>

    <form class="shop-filters">
        <input name="search" value="{{ request('search') }}" placeholder="Cari semen, cat, besi, perkakas...">
        <select name="category">
            <option value="">Semua kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button>Cari Produk</button>
    </form>

    <section class="shop-grid">
        @forelse($products as $product)
            <article class="shop-product">
                <div class="shop-product-image">
                    @if($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
                    @else
                        <span>UB</span>
                    @endif
                </div>
                <div class="shop-product-body">
                    <small>{{ $product->category?->name ?? 'Produk Toko' }}</small>
                    <h2>{{ $product->name }}</h2>
                    <strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                    <p>Stok {{ $product->stock }} {{ $product->unit }}</p>
                    <form method="post" action="{{ route('shop.cart.add', $product) }}">
                        @csrf
                        <button @disabled($product->stock < 1)>{{ $product->stock > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="shop-empty"><b>Produk belum tersedia.</b><p>Coba pilih kategori lain atau hubungi toko.</p></div>
        @endforelse
    </section>

    {{ $products->links() }}
@endsection
