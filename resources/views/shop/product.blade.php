@extends('layouts.shop')

@section('title', $product->name)

@section('content')
    <nav class="rd-crumb" aria-label="Breadcrumb">
        <a href="{{ route('shop.catalog') }}">Katalog</a>
        <span class="material-symbols-outlined">chevron_right</span>
        @if ($product->category)
            <a href="{{ route('shop.catalog', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a>
            <span class="material-symbols-outlined">chevron_right</span>
        @endif
        <span aria-current="page">{{ $product->name }}</span>
    </nav>

    <section class="rd-detail">
        <div class="rd-media {{ $product->stock < 1 ? 'is-out' : '' }}">
            @if ($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
            @else
                <span>UB</span>
            @endif
            <span class="red-stock {{ $product->stock < 1 ? 'empty' : ($product->stock <= 5 ? 'low' : '') }}">
                <i></i>{{ $product->stock < 1 ? 'Stok habis' : ($product->stock <= 5 ? 'Stok menipis' : 'Stok tersedia') }}
            </span>
        </div>

        <div class="rd-info">
            <span class="rd-eyebrow">{{ $product->category?->name ?? 'Material Bangunan' }}</span>
            <h1>{{ $product->name }}</h1>
            @if ($product->brand || $product->specification)
                <p class="rd-subtitle">
                    @if ($product->brand){{ $product->brand }}@endif
                    @if ($product->brand && $product->specification) &middot; @endif
                    @if ($product->specification){{ $product->specification }}@endif
                </p>
            @endif

            <div class="rd-buybox">
                <div class="rd-price">
                    <small>Harga per {{ $product->unit }}</small>
                    <strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                </div>

                @if ($product->stock > 0)
                    <form method="post" action="{{ route('shop.cart.add', $product) }}" class="rd-buy-form">
                        @csrf
                        <label class="sr-only" for="detail-quantity-{{ $product->id }}">Jumlah {{ $product->name }}</label>
                        <input id="detail-quantity-{{ $product->id }}" type="number" name="quantity" min="1" max="{{ $product->stock }}" value="1">
                        <button><span class="material-symbols-outlined">add_shopping_cart</span>Tambah ke Keranjang</button>
                    </form>
                @else
                    <button class="rd-buy-disabled" type="button" disabled><span class="material-symbols-outlined">block</span>Stok Habis</button>
                @endif

                @if ($contact?->whatsapp)
                    <a class="rd-wa" href="https://wa.me/{{ preg_replace('/\D+/', '', $contact->whatsapp) }}" target="_blank" rel="noopener">
                        <span class="material-symbols-outlined">chat</span>Tanya via WhatsApp
                    </a>
                @endif
            </div>

            <dl class="rd-specs">
                <div>
                    <dt>Merek</dt>
                    <dd>{{ $product->brand ?: '-' }}</dd>
                </div>
                <div>
                    <dt>Spesifikasi / Ukuran</dt>
                    <dd>{{ $product->specification ?: '-' }}</dd>
                </div>
                <div>
                    <dt>Satuan</dt>
                    <dd>Per {{ $product->unit }}</dd>
                </div>
                <div>
                    <dt>Ketersediaan</dt>
                    <dd>{{ $product->stock > 0 ? 'Tersedia ('.$product->stock.' '.$product->unit.')' : 'Habis' }}</dd>
                </div>
            </dl>

            @if ($product->description)
                <section class="rd-desc">
                    <h2>Deskripsi Produk</h2>
                    <p>{!! nl2br(e($product->description)) !!}</p>
                </section>
            @endif

            <ul class="rd-notes">
                <li><span class="material-symbols-outlined">storefront</span>Ambil langsung di toko</li>
                <li><span class="material-symbols-outlined">payments</span>Bayar di kasir saat pengambilan</li>
                <li><span class="material-symbols-outlined">verified_user</span>Cek kondisi barang sebelum bayar</li>
            </ul>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="rd-related">
            <header>
                <h2>Produk Serupa</h2>
                <a href="{{ route('shop.catalog') }}">Lihat semua <span class="material-symbols-outlined">arrow_forward</span></a>
            </header>
            <div class="red-product-grid">
                @foreach ($related as $item)
                    <article class="red-product {{ $item->stock < 1 ? 'is-out' : '' }}">
                        <a class="red-product-image" href="{{ route('shop.product.show', $item) }}">
                            @if ($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" loading="lazy">
                            @else
                                <span>UB</span>
                            @endif
                        </a>
                        <div class="red-product-body">
                            <span class="red-stock {{ $item->stock < 1 ? 'empty' : ($item->stock <= 5 ? 'low' : '') }}"><i></i>{{ $item->stock < 1 ? 'Stok habis' : ($item->stock <= 5 ? 'Stok menipis' : 'Stok tersedia') }} &middot; {{ $item->stock }} {{ $item->unit }}</span>
                            <h3><a href="{{ route('shop.product.show', $item) }}">{{ $item->name }}</a></h3>
                            <p>Per {{ $item->unit }}</p>
                            <strong>Rp {{ number_format($item->price, 0, ',', '.') }}</strong>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
@endsection
