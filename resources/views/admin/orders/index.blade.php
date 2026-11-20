@extends('layouts.admin')

@section('page-title', 'Pesanan')

@section('content')
    <div class="section-head">
        <div>
            <h2>Pesanan Pelanggan</h2>
            <p>Cek pesanan, ubah status, lalu cetak nota saat pesanan selesai diproses.</p>
        </div>
    </div>

    <section class="panel">
        <form class="filters">
            <select name="status">
                <option value="">Semua status</option>
                @foreach($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn secondary">Filter</button>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><b>{{ $order->order_number }}</b></td>
                            <td>
                                {{ $order->customer_name }}
                                @if($order->customer_phone)
                                    <small>{{ $order->customer_phone }}</small>
                                @endif
                            </td>
                            <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td><span class="badge order-{{ $order->status }}">{{ $statuses[$order->status] }}</span></td>
                            <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                            <td><a href="{{ route('admin.orders.show', $order) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Belum ada pesanan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $orders->links() }}
    </section>
@endsection
