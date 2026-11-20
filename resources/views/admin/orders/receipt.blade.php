<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Nota {{ $order->order_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #17243b; margin: 36px; }
        .head { display: flex; justify-content: space-between; border-bottom: 2px solid #c9a227; padding-bottom: 16px; }
        h1 { margin: 0; font-size: 22px; }
        p { line-height: 1.5; }
        table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        th, td { border-bottom: 1px solid #d9dee7; padding: 10px 8px; text-align: left; }
        th:last-child, td:last-child { text-align: right; }
        .total { font-size: 17px; font-weight: bold; }
        @media print { .no-print { display: none; } body { margin: 18px; } }
    </style>
</head>
<body>
    <button class="no-print" onclick="window.print()">Cetak Nota</button>

    <div class="head">
        <div>
            <h1>USAHA BERSAMA 2</h1>
            <p>Nota Pesanan: <b>{{ $order->order_number }}</b></p>
        </div>
        <div>
            <b>{{ $order->created_at->format('d M Y, H:i') }}</b>
            <p>Status: {{ \App\Models\Order::STATUSES[$order->status] }}</p>
        </div>
    </div>

    <p>
        <b>Pelanggan:</b> {{ $order->customer_name }}<br>
        <b>Telepon:</b> {{ $order->customer_phone ?: '-' }}<br>
        <b>Alamat:</b> {{ $order->customer_address ?: '-' }}
    </p>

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
                    <td>{{ $item->product_name }}</td>
                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total">
                <td colspan="3">Total</td>
                <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    @if($order->admin_note)
        <p><b>Catatan:</b> {{ $order->admin_note }}</p>
    @endif
</body>
</html>
