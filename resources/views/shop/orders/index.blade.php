@extends('layouts.shop')

@section('title', 'Pesanan Saya')

@section('content')
    <section class="red-page-head"><div><span class="red-overline">Riwayat Belanja</span><h1>Pesanan Saya</h1></div></section>
    <section class="red-orders">
        @forelse($orders as $order)
            <a class="red-order-card" href="{{ route('shop.orders.show', $order) }}"><div class="red-order-top"><div class="red-order-icon"><span class="material-symbols-outlined">inventory_2</span></div><div class="red-order-info"><h3>{{ $order->items->pluck('product_name')->take(2)->join(', ') }}</h3>@if($order->items->count() > 2)<p>+{{ $order->items->count() - 2 }} produk lainnya</p>@endif<span>{{ $order->order_number }} · {{ $order->created_at->format('d M Y, H:i') }}</span>@if($order->has_status_update)<small><i></i>Notifikasi baru</small>@endif</div><em class="red-status status-{{ $order->status }}">{{ \App\Models\Order::STATUSES[$order->status] }}</em></div><div class="red-order-bottom"><span>Total belanja</span><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong><b>Lihat detail <span class="material-symbols-outlined">arrow_forward</span></b></div></a>
        @empty
            <div class="red-empty"><span class="material-symbols-outlined">inventory_2</span><h2>Belum ada pesanan.</h2><p>Produk yang dipesan akan muncul di sini.</p><a class="red-primary" href="{{ route('shop.catalog') }}">Mulai Belanja</a></div>
        @endforelse
    </section>
    <div class="red-pagination">{{ $orders->links() }}</div>
@endsection
