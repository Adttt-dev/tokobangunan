@extends('layouts.shop')

@section('title', 'Detail Pesanan')

@section('content')
    <div class="sx-head sx-order-head">
        <div>
            <p class="sx-eyebrow">Detail pesanan</p>
            <h1>{{ $order->order_number }}</h1>
            <p>Dibuat pada {{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>
        <a class="sx-back" href="{{ route('shop.orders.index') }}">
            <svg class="ic ic-sm" viewBox="0 0 24 24"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
            Semua Pesanan
        </a>
    </div>

    <div class="sx-layout sx-order-detail-layout">
        <section class="sx-card sx-detail-card">
            <div class="sx-card-head">
                <h2>Barang Pesanan</h2>
                <span>{{ $order->items->count() }} produk</span>
            </div>
            <div class="sx-detail-items">
                @foreach($order->items as $item)
                    <div class="sx-detail-item">
                        <span class="sx-detail-quantity">{{ $item->quantity }}×</span>
                        <b>{{ $item->product_name }}</b>
                        <strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                    </div>
                @endforeach
            </div>
            <div class="sx-detail-total">
                <span>Total Belanja</span>
                <b>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</b>
            </div>
        </section>

        <aside class="sx-card sx-summary sx-order-summary">
            <span class="sx-summary-label">Status Pesanan</span>
            <em class="shop-status shop-status-{{ $order->status }}">{{ \App\Models\Order::STATUSES[$order->status] }}</em>
            <div class="sx-note">
                <svg class="ic" viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                <span>Bayar langsung di toko setelah pesanan siap diambil.</span>
            </div>
            @if($order->admin_note)
                <div class="sx-admin-note"><b>Catatan toko</b><p>{{ $order->admin_note }}</p></div>
            @endif
        </aside>
    </div>
@endsection
