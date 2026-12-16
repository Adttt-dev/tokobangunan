@extends('layouts.admin')

@section('page-title', 'Pesanan')

@section('content')
    <div class="section-head">
        <div>
            <h2>Pesanan Pelanggan</h2>
            <p>Cek pesanan, ubah status, lalu cetak nota saat pesanan selesai diproses.</p>
        </div>
    </div>

    {{-- Filter status (parameter tetap: ?status=...) --}}
    <nav class="od-chips" aria-label="Filter status">
        <a class="od-chip {{ request('status') ? '' : 'is-active' }}" href="{{ route('admin.orders.index') }}">Semua</a>
        @foreach ($statuses as $value => $label)
            <a class="od-chip od-chip-{{ $value }} {{ request('status') === $value ? 'is-active' : '' }}"
                href="{{ route('admin.orders.index', ['status' => $value]) }}">
                <i></i>{{ $label }}
            </a>
        @endforeach
    </nav>

    <section class="panel od-panel">
        <div class="od-panel-head">
            <b>Daftar Pesanan</b>
            <span>
                {{ method_exists($orders, 'total') ? $orders->total() : $orders->count() }} pesanan
                @if (request('status') && isset($statuses[request('status')]))
                    · {{ $statuses[request('status')] }}
                @endif
            </span>
        </div>

        <div class="table-wrap">
            <table class="od-table">
                <thead>
                    <tr>
                        <th>Pesanan & Produk</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        @php($firstItem = $order->items->first())
                        <tr>
                            <td data-label="Pesanan">
                                <div class="od-product">
                                    @if ($firstItem?->product_image)
                                        <img src="{{ asset('storage/' . $firstItem->product_image) }}"
                                            alt="{{ $firstItem->product_name }}">
                                    @else
                                        <span>UB</span>
                                    @endif
                                    <div>
                                        <b>{{ $order->order_number }} <span class="od-time">{{ $order->created_at->format('d M Y, H:i') }}</span></b>
                                        <small>{{ $firstItem?->product_name ?? 'Produk pesanan' }}</small>
                                        @if ($order->items->count() > 1)
                                            <em>+{{ $order->items->count() - 1 }} produk lainnya</em>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td data-label="Pelanggan">
                                <div class="od-customer">
                                    <span class="od-avatar">{{ strtoupper(mb_substr($order->customer_name, 0, 1)) }}</span>
                                    <div>
                                        <b>{{ $order->customer_name }}</b>
                                        @if ($order->customer_phone)
                                            <small>{{ $order->customer_phone }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="od-total" data-label="Total">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td data-label="Status">
                                <span class="badge od-badge order-{{ $order->status }}">{{ $statuses[$order->status] }}</span>
                            </td>
                            <td data-label="Aksi">
                                <a class="od-detail" href="{{ route('admin.orders.show', $order) }}">
                                    Detail
                                    <svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="od-empty">
                                    <div>
                                        <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                                            <path d="M12 22V12" />
                                            <path d="m3.3 7 8.7 5 8.7-5" />
                                        </svg>
                                    </div>
                                    <b>Belum ada pesanan masuk.</b>
                                    <p>Pesanan dari pelanggan akan muncul di sini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="od-pagination">{{ $orders->links() }}</div>
    </section>
@endsection