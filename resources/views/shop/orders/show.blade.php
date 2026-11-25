@extends('layouts.shop')

@section('title', 'Detail Pesanan')

@section('content')
    <div class="shop-page-head"><div><p>Detail pesanan</p><h1>{{ $order->order_number }}</h1></div><a href="{{ route('shop.orders.index') }}">Kembali</a></div>
    <div class="checkout-layout">
        <section class="shop-card shop-order-detail">
            <h2>Barang Pesanan</h2>
            @foreach($order->items as $item)
                <div><span>{{ $item->product_name }} × {{ $item->quantity }}</span><b>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</b></div>
            @endforeach
            <hr>
            <div class="shop-order-total"><span>Total</span><b>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</b></div>
        </section>
        <aside class="shop-summary"><span>Status Pesanan</span><em class="shop-status shop-status-{{ $order->status }}">{{ \App\Models\Order::STATUSES[$order->status] }}</em><p>Pesanan dibuat: {{ $order->created_at->format('d M Y, H:i') }}</p>@if($order->admin_note)<p><b>Catatan toko:</b><br>{{ $order->admin_note }}</p>@endif<p>Bayar langsung di toko setelah pesanan siap diambil.</p></aside>
    </div>
@endsection
