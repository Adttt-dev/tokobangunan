@extends('layouts.shop')

@section('title', 'Checkout')

@section('content')
    <div class="shop-page-head"><div><p>Konfirmasi pesanan</p><h1>Checkout</h1></div><a href="{{ route('shop.cart') }}">Kembali ke Keranjang</a></div>

    <div class="checkout-layout">
        <form class="shop-card checkout-form" method="post" action="{{ route('shop.checkout.store') }}">
            @csrf
            <h2>Data Pengambilan</h2>
            <p>Pesanan dibayar dan diambil langsung di toko setelah status berubah menjadi siap diambil.</p>
            <label>Nama Pemesan<input value="{{ auth()->user()->name }}" disabled></label>
            <label>Nomor WhatsApp / Telepon<input name="customer_phone" value="{{ old('customer_phone') }}" required></label>
            <label>Alamat<textarea name="customer_address" required>{{ old('customer_address') }}</textarea></label>
            @if($errors->any())<div class="shop-error">{{ $errors->first() }}</div>@endif
            <button>Pesan Sekarang</button>
        </form>
        <aside class="shop-summary"><span>Ringkasan Pesanan</span>@foreach($items as $item)<p>{{ $item['product']->name }} × {{ $item['quantity'] }}</p>@endforeach><b>Rp {{ number_format($total, 0, ',', '.') }}</b></aside>
    </div>
@endsection
