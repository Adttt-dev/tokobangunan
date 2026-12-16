<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota {{ $order->order_number }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 32px 16px;
            background: #eef1f5;
            color: #17243b;
            font-family: Inter, Arial, Helvetica, sans-serif;
            font-size: 13px;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .toolbar { max-width: 820px; margin: 0 auto 16px; display: flex; justify-content: flex-end; }
        .print-btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 18px; border: 0; border-radius: 10px;
            background: linear-gradient(135deg, #c9a227, #ad8514);
            color: #fff; font: inherit; font-weight: 800; cursor: pointer;
            box-shadow: 0 7px 15px rgba(181, 142, 27, .25);
        }
        .print-btn svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        .sheet {
            max-width: 820px; margin: 0 auto; overflow: hidden;
            background: #fff; border-radius: 16px;
            box-shadow: 0 14px 36px rgba(13, 30, 55, .1);
        }
        .top {
            display: flex; justify-content: space-between; align-items: center; gap: 20px;
            padding: 28px 36px; background: linear-gradient(115deg, #0e1d32, #1b385b); color: #fff;
            border-bottom: 4px solid #c9a227;
        }
        .brand { display: flex; align-items: center; gap: 14px; }
        .logo {
            display: grid; place-items: center; width: 50px; height: 50px; border-radius: 14px;
            background: linear-gradient(135deg, #e2c34c, #b28615); color: #172235; font-weight: 900; font-size: 18px;
        }
        .brand h1 { margin: 0; font-size: 19px; letter-spacing: .05em; }
        .brand p { margin: 3px 0 0; color: #aebed0; font-size: 11px; letter-spacing: .12em; text-transform: uppercase; }
        .doc { text-align: right; }
        .doc small { display: block; color: #e7cb6d; font-size: 10px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
        .doc b { display: block; margin-top: 4px; font-size: 17px; }
        .doc span { display: block; margin-top: 4px; color: #c3d0e0; font-size: 12px; }

        .body { padding: 30px 36px 34px; }
        .meta { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .box { padding: 16px 18px; border: 1px solid #e6eaf0; border-radius: 12px; background: #fafbfd; }
        .box h3 { margin: 0 0 10px; color: #8c6c0c; font-size: 10px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
        .box p { margin: 0 0 5px; line-height: 1.6; }
        .box p:last-child { margin-bottom: 0; }
        .box .k { color: #718096; display: inline-block; min-width: 72px; }
        .status {
            display: inline-block; padding: 4px 11px; border-radius: 99px;
            background: #fff5d6; color: #926d00; font-size: 11px; font-weight: 800;
        }

        table { width: 100%; margin-top: 24px; border-collapse: collapse; }
        thead th {
            padding: 11px 12px; background: #0e1d32; color: #fff;
            font-size: 10.5px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; text-align: left;
        }
        thead th:first-child { border-radius: 9px 0 0 9px; }
        thead th:last-child { border-radius: 0 9px 9px 0; }
        th.num, td.num { text-align: right; }
        td { padding: 13px 12px; border-bottom: 1px solid #e9edf3; }
        tbody tr:nth-child(even) td { background: #fafbfd; }
        td.name { font-weight: 700; }

        .sum { display: flex; justify-content: flex-end; margin-top: 18px; }
        .sum-box {
            min-width: 300px; padding: 16px 20px; border: 1px solid #e3d49a; border-radius: 12px; background: #fffbeb;
            display: flex; justify-content: space-between; align-items: center; gap: 24px;
        }
        .sum-box span { color: #6e5a14; font-weight: 700; }
        .sum-box b { color: #8c6c0c; font-size: 20px; letter-spacing: -.02em; }

        .note { margin-top: 22px; padding: 14px 16px; border-left: 4px solid #c9a227; border-radius: 0 10px 10px 0; background: #fafbfd; }
        .note b { display: block; margin-bottom: 4px; color: #8c6c0c; font-size: 10px; letter-spacing: .12em; text-transform: uppercase; }

        .sign { display: flex; justify-content: space-between; gap: 24px; margin-top: 44px; }
        .sign div { width: 200px; text-align: center; color: #516176; }
        .sign i { display: block; height: 56px; margin-bottom: 6px; border-bottom: 1px solid #94a0b2; }

        .foot { padding: 16px 36px; border-top: 1px dashed #d5dce6; background: #fafbfd; color: #718096; font-size: 11.5px; text-align: center; line-height: 1.6; }
        .foot b { color: #17243b; }

        @page { size: A4; margin: 12mm; }
        @media print {
            body { padding: 0; background: #fff; }
            .toolbar { display: none; }
            .sheet { max-width: none; border-radius: 0; box-shadow: none; }
        }
        @media (max-width: 640px) {
            .top { flex-direction: column; align-items: flex-start; padding: 22px; }
            .doc { text-align: left; }
            .body { padding: 22px; }
            .meta { grid-template-columns: 1fr; }
            .sum-box { min-width: 0; width: 100%; }
        }
    </style>
</head>

<body>
    <div class="toolbar no-print">
        <button class="print-btn no-print" onclick="window.print()">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M6 9V3h12v6" />
                <rect x="6" y="14" width="12" height="7" rx="1" />
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
            </svg>
            Cetak Nota
        </button>
    </div>

    <div class="sheet">
        <div class="top">
            <div class="brand">
                <div class="logo">UB</div>
                <div>
                    <h1>USAHA BERSAMA 2</h1>
                    <p>Toko Bahan Bangunan</p>
                </div>
            </div>
            <div class="doc">
                <small>Nota Pesanan</small>
                <b>{{ $order->order_number }}</b>
                <span>{{ $order->created_at->format('d M Y, H:i') }}</span>
            </div>
        </div>

        <div class="body">
            <div class="meta">
                <div class="box">
                    <h3>Data Pelanggan</h3>
                    <p><span class="k">Nama</span><b>{{ $order->customer_name }}</b></p>
                    <p><span class="k">Telepon</span>{{ $order->customer_phone ?: '-' }}</p>
                    <p><span class="k">Alamat</span>{{ $order->customer_address ?: '-' }}</p>
                </div>
                <div class="box">
                    <h3>Info Pesanan</h3>
                    <p><span class="k">No. Nota</span><b>{{ $order->order_number }}</b></p>
                    <p><span class="k">Tanggal</span>{{ $order->created_at->format('d M Y, H:i') }}</p>
                    <p><span class="k">Status</span><span class="status">{{ \App\Models\Order::STATUSES[$order->status] }}</span></p>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th class="num">Harga</th>
                        <th class="num">Jumlah</th>
                        <th class="num">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="name">{{ $item->product_name }}</td>
                            <td class="num">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="num">{{ $item->quantity }}</td>
                            <td class="num">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="sum">
                <div class="sum-box">
                    <span>Total Pembayaran</span>
                    <b>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</b>
                </div>
            </div>

            @if ($order->admin_note)
                <div class="note">
                    <b>Catatan</b>
                    {{ $order->admin_note }}
                </div>
            @endif

            <div class="sign">
                <div><i></i>Pelanggan</div>
                <div><i></i>Hormat Kami</div>
            </div>
        </div>

        <div class="foot">
            <b>Terima kasih telah berbelanja di Usaha Bersama 2.</b><br>
            Simpan nota ini sebagai bukti pemesanan. Pembayaran dilakukan saat pengambilan barang di toko.
        </div>
    </div>
</body>

</html>