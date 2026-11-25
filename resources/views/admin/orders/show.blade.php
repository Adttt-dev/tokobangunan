@extends('layouts.admin')

@section('page-title', 'Detail Pesanan')

@section('content')
    <div class="section-head">
        <div>
            <h2>{{ $order->order_number }}</h2>
            <p>Masuk pada {{ $order->created_at->format('d M Y, H:i') }}.</p>
        </div>
        <div class="form-actions">
            <a class="btn secondary" href="{{ route('admin.orders.index') }}">Kembali</a>
            <a class="btn" href="{{ route('admin.orders.receipt', $order) }}" target="_blank">Cetak Nota</a>
        </div>
    </div>

    <div class="order-detail-grid">
        <section class="panel customer-location-card">
            <div class="customer-location-heading">
                <div>
                    <p>Informasi pengambilan</p>
                    <h2>Lokasi Pelanggan</h2>
                </div>
                <span class="location-pin">⌖</span>
            </div>
            <div class="info-grid">
                <div><span>Nama Pemesan</span><b>{{ $order->customer_name }}</b></div>
                <div><span>WhatsApp / Telepon</span><b>{{ $order->customer_phone ?: '-' }}</b></div>
                <div class="info-wide"><span>Alamat Lengkap</span><p>{{ $order->customer_address ?: '-' }}</p></div>
            </div>
        </section>

        <section class="panel">
            <h2>Proses Pesanan</h2>
            <form method="post" action="{{ route('admin.orders.update', $order) }}">
                @csrf
                @method('PUT')

                <label>
                    Status Pesanan
                    <select name="status" required>
                        @foreach($statuses as $value => $label)
                            <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <label>
                    Catatan Admin
                    <textarea name="admin_note" placeholder="Contoh: Pesanan dapat diambil setelah pukul 15.00.">{{ old('admin_note', $order->admin_note) }}</textarea>
                </label>

                <button class="btn">Update Status</button>
            </form>
        </section>
    </div>

    <section class="panel order-items">
        <h2>Rincian Barang</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td><div class="product-cell">@if($item->product_image)<img src="{{ asset('storage/'.$item->product_image) }}" alt="{{ $item->product_name }}">@else<span class="product-thumb">UB</span>@endif<b>{{ $item->product_name }}</b></div></td>
                            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3">Total</th>
                        <th>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>
@endsection
