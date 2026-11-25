@extends('layouts.shop')

@section('title', 'Keranjang')

@section('content')
    <div class="shop-page-head"><div><p>Belanja Anda</p><h1>Keranjang</h1></div><a href="{{ route('shop.catalog') }}">Lanjut Belanja</a></div>

    @if($items->isNotEmpty())
        <div class="cart-layout">
            <section class="shop-card">
                @foreach($items as $item)
                    <article class="cart-item">
                        <div><b>{{ $item['product']->name }}</b><span>Rp {{ number_format($item['product']->price, 0, ',', '.') }} / {{ $item['product']->unit }}</span></div>
                        <form method="post" action="{{ route('shop.cart.update', $item['product']) }}">
                            @csrf @method('PATCH')
                            <input type="number" name="quantity" min="0" max="{{ $item['product']->stock }}" value="{{ $item['quantity'] }}">
                            <button>Update</button>
                        </form>
                        <strong>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</strong>
                    </article>
                @endforeach
            </section>
            <aside class="shop-summary"><span>Total Belanja</span><b>Rp {{ number_format($total, 0, ',', '.') }}</b><a href="{{ route('shop.checkout') }}">Lanjut Checkout</a></aside>
        </div>
    @else
        <section class="shop-empty"><b>Keranjang masih kosong.</b><p>Pilih produk dari katalog untuk mulai berbelanja.</p><a href="{{ route('shop.catalog') }}">Lihat Katalog</a></section>
    @endif
@endsection
