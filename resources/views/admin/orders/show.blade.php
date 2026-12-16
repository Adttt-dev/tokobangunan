@extends('layouts.admin')

@section('page-title', 'Detail Pesanan')

@section('content')
    @php
        $flow = ['menunggu', 'diproses', 'siap_diambil', 'selesai'];
        $currentIndex = array_search($order->status, $flow, true);
        $cancelled = $order->status === 'dibatalkan';

        // Nomor WhatsApp: 08xx -> 628xx
        $waDigits = preg_replace('/\D+/', '', (string) $order->customer_phone);
        if ($waDigits !== '' && str_starts_with($waDigits, '0')) {
            $waDigits = '62' . substr($waDigits, 1);
        }
        $totalQty = $order->items->sum('quantity');
    @endphp

    <div class="section-head">
        <div>
            <h2>{{ $order->order_number }}</h2>
            <p>Masuk pada {{ $order->created_at->format('d M Y, H:i') }}.</p>
        </div>
        <div class="form-actions">
            <a class="btn secondary od-btn" href="{{ route('admin.orders.index') }}">
                <svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                Kembali
            </a>
            <a class="btn od-btn" href="{{ route('admin.orders.receipt', $order) }}" target="_blank">
                <svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6 9V3h12v6" />
                    <rect x="6" y="14" width="12" height="7" rx="1" />
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                </svg>
                Cetak Nota
            </a>
        </div>
    </div>

    {{-- ===== Ringkasan + progres status ===== --}}
    <section class="od-hero">
        <div class="od-hero-top">
            <div>
                <span class="od-hero-label">Status saat ini</span>
                <span class="badge od-badge order-{{ $order->status }}">{{ $statuses[$order->status] }}</span>
            </div>
            <div class="od-hero-stats">
                <div><small>Jumlah item</small><b>{{ $order->items->count() }} produk · {{ $totalQty }} pcs</b></div>
                <div><small>Total pesanan</small><b class="od-gold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</b></div>
            </div>
        </div>

        @if ($cancelled)
            <div class="od-cancelled">
                <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <path d="m15 9-6 6M9 9l6 6" />
                </svg>
                Pesanan ini dibatalkan.
            </div>
        @else
            <ol class="od-steps">
                @foreach ($flow as $i => $key)
                    <li class="{{ $currentIndex !== false && $i < $currentIndex ? 'is-done' : ($i === $currentIndex ? 'is-now' : '') }}">
                        <span>
                            @if ($currentIndex !== false && $i < $currentIndex)
                                <svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 5 5L20 7" /></svg>
                            @else
                                {{ $i + 1 }}
                            @endif
                        </span>
                        <b>{{ $statuses[$key] ?? ucfirst($key) }}</b>
                    </li>
                @endforeach
            </ol>
        @endif
    </section>

    <div class="od-layout">
        {{-- ===== Kolom kiri ===== --}}
        <div class="od-col">
            <section class="panel od-card">
                <div class="od-card-head">
                    <span class="od-card-icon">
                        <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21Z" />
                            <circle cx="12" cy="9.5" r="2.5" />
                        </svg>
                    </span>
                    <div>
                        <small>Informasi pengambilan</small>
                        <h2>Lokasi Pelanggan</h2>
                    </div>
                </div>

                <div class="od-person">
                    <span class="od-avatar od-avatar-lg">{{ strtoupper(mb_substr($order->customer_name, 0, 1)) }}</span>
                    <div>
                        <small>Nama Pemesan</small>
                        <b>{{ $order->customer_name }}</b>
                    </div>
                </div>

                <div class="od-info">
                    <div>
                        <small>WhatsApp / Telepon</small>
                        <b>{{ $order->customer_phone ?: '-' }}</b>
                        @if ($waDigits)
                            <a class="od-wa" href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener">
                                <svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M21 11.5a8.4 8.4 0 0 1-12.4 7.4L3 21l2.2-5.4A8.4 8.4 0 1 1 21 11.5Z" />
                                </svg>
                                Hubungi via WhatsApp
                            </a>
                        @endif
                    </div>
                    <div>
                        <small>Alamat Lengkap</small>
                        <p>{{ $order->customer_address ?: '-' }}</p>
                    </div>
                </div>
            </section>

            <section class="panel od-card">
                <div class="od-card-head">
                    <span class="od-card-icon">
                        <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                            <path d="M12 22V12" />
                            <path d="m3.3 7 8.7 5 8.7-5" />
                        </svg>
                    </span>
                    <div>
                        <small>{{ $order->items->count() }} produk</small>
                        <h2>Rincian Barang</h2>
                    </div>
                </div>

                <div class="table-wrap">
                    <table class="od-table od-items">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="product-cell">
                                            @if ($item->product_image)
                                                <img src="{{ asset('storage/' . $item->product_image) }}" alt="{{ $item->product_name }}">
                                            @else
                                                <span class="product-thumb">UB</span>
                                            @endif
                                            <b>{{ $item->product_name }}</b>
                                        </div>
                                    </td>
                                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td><span class="od-qty">× {{ $item->quantity }}</span></td>
                                    <td class="od-total">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3">Total</th>
                                <th class="od-grand">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>
        </div>

        {{-- ===== Kolom kanan ===== --}}
        <aside class="od-col od-side">
            <section class="panel od-card">
                <div class="od-card-head">
                    <span class="od-card-icon">
                        <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 20h9" />
                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" />
                        </svg>
                    </span>
                    <div>
                        <small>Ubah status & catatan</small>
                        <h2>Proses Pesanan</h2>
                    </div>
                </div>

                <form class="od-form" method="post" action="{{ route('admin.orders.update', $order) }}">
                    @csrf
                    @method('PUT')

                    <label>
                        Status Pesanan
                        <select name="status" required>
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label>
                        Catatan Admin
                        <textarea name="admin_note" placeholder="Contoh: Pesanan dapat diambil setelah pukul 15.00.">{{ old('admin_note', $order->admin_note) }}</textarea>
                    </label>

                    <button class="btn od-btn od-block">
                        <svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 5 5L20 7" /></svg>
                        Update Status
                    </button>
                </form>
            </section>
        </aside>
    </div>
@endsection