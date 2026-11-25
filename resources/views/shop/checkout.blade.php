@extends('layouts.shop')

@section('title', 'Checkout')

@section('content')
    <div class="shop-page-head"><div><p>Konfirmasi pesanan</p><h1>Checkout</h1></div><a href="{{ route('shop.cart') }}">Kembali ke Keranjang</a></div>

    <div class="checkout-layout">
        <form class="shop-card checkout-form" method="post" action="{{ route('shop.checkout.store') }}">
            @csrf
            <h2>Data Pengambilan</h2>
            <p>Masuk dulu sebelum checkout. Data kontak dan alamat ini tersimpan ke profil agar pesanan berikutnya lebih cepat.</p>
            <div class="checkout-customer"><span>Pemesan</span><b>{{ $user->name }}</b><small>{{ $user->email }}</small></div>
            <label>Nomor WhatsApp / Telepon<input name="customer_phone" value="{{ old('customer_phone', $user->phone) }}" placeholder="Contoh: 0812 3456 7890" required></label>
            <label>Alamat lengkap<textarea name="customer_address" required placeholder="Nama jalan, nomor rumah, kelurahan, kecamatan, kota/kabupaten, kode pos">{{ old('customer_address', $user->address) }}</textarea></label>
            @if($errors->any())<div class="shop-error">{{ $errors->first() }}</div>@endif
            <button>Pesan Sekarang</button>
        </form>
        <aside class="shop-summary"><span>Ringkasan Pesanan</span>@foreach($items as $item)<p>{{ $item['product']->name }} × {{ $item['quantity'] }}</p>@endforeach><b>Rp {{ number_format($total, 0, ',', '.') }}</b></aside>
    </div>
@endsection
