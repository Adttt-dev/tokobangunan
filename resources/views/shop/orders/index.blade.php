@extends('layouts.shop')

@section('title', 'Pesanan Saya')

@section('content')
    <div class="shop-page-head"><div><p>Riwayat belanja</p><h1>Pesanan Saya</h1></div></div>
    <section class="shop-card shop-orders">
        @forelse($orders as $order)
            <a href="{{ route('shop.orders.show', $order) }}">
                <div><b>{{ $order->order_number }}</b><span>{{ $order->created_at->format('d M Y, H:i') }}</span></div>
                <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                <em class="shop-status shop-status-{{ $order->status }}">{{ \App\Models\Order::STATUSES[$order->status] }}</em>
            </a>
        @empty
            <div class="shop-empty"><b>Belum ada pesanan.</b><p>Produk yang dipesan akan muncul di sini.</p></div>
        @endforelse
    </section>
    {{ $orders->links() }}
@endsection
