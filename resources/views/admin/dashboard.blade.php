@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
    @php
        $now = now('Asia/Jakarta')->locale('id');
        $hour = $now->hour;
        $greet = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 19 ? 'Selamat sore' : 'Selamat malam'));
    @endphp

    {{-- ===== HERO ===== --}}
    <section class="dx-hero">
        <div class="dx-hero-main">
            <span class="dx-chip">
                <svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="3" /><path d="M3 9h18M8 2v4M16 2v4" /></svg>
                {{ $now->translatedFormat('l, d F Y') }}
            </span>
            <h2>{{ $greet }}, Admin</h2>
            <p>Kelola produk, pantau pesanan pelanggan, dan cetak nota dari satu tempat.</p>
            <div class="dx-hero-actions">
                <a class="btn dx-btn" href="{{ route('admin.products.create') }}">
                    <svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                    Tambah Produk
                </a>
                <a class="dh-ghost" href="{{ route('admin.orders.index') }}">Lihat Pesanan</a>
            </div>
        </div>

        <div class="dx-hero-art" aria-hidden="true">
            <div class="dx-glass">
                <span class="dx-glass-ic">
                    <svg class="ic" viewBox="0 0 24 24"><path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" /><path d="M12 22V12" /><path d="m3.3 7 8.7 5 8.7-5" /></svg>
                </span>
                <div><small>Produk di katalog</small><b>{{ $productCount }}</b></div>
            </div>
            <div class="dx-glass dx-glass-2">
                <span class="dx-pulse {{ $pendingOrderCount > 0 ? '' : 'is-ok' }}"></span>
                <div>
                    <small>Pesanan menunggu</small>
                    <b>{{ $pendingOrderCount > 0 ? $pendingOrderCount . ' perlu diproses' : 'Semua beres' }}</b>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== STATS ===== --}}
    <div class="dx-stats">
        <a class="dx-stat" href="{{ route('admin.products.index') }}">
            <div class="dx-stat-top">
                <span class="dx-stat-ic">
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" /><path d="M12 22V12" /><path d="m3.3 7 8.7 5 8.7-5" /></svg>
                </span>
                <span class="dx-go"><svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9" /></svg></span>
            </div>
            <b>{{ $productCount }}</b>
            <strong>Total Produk</strong>
            <small>Produk yang tampil di katalog toko</small>
        </a>

        <a class="dx-stat" href="{{ route('admin.categories.index') }}">
            <div class="dx-stat-top">
                <span class="dx-stat-ic">
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="m4 7 8-4 8 4-8 4-8-4Z" /><path d="m4 12 8 4 8-4M4 17l8 4 8-4" /></svg>
                </span>
                <span class="dx-go"><svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9" /></svg></span>
            </div>
            <b>{{ $categoryCount }}</b>
            <strong>Total Kategori</strong>
            <small>Kelompok material bangunan</small>
        </a>

        <a class="dx-stat {{ $outOfStockCount > 0 ? 'is-warn' : 'is-clear' }}" href="{{ route('admin.products.index', ['stock' => 'habis']) }}">
            <div class="dx-stat-top">
                <span class="dx-stat-ic">
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M10.3 3.7 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.7a2 2 0 0 0-3.4 0Z" /><path d="M12 9v4" /><path d="M12 17h.01" /></svg>
                </span>
                <span class="dx-pill">{{ $outOfStockCount > 0 ? 'Perlu restock' : 'Stok aman' }}</span>
            </div>
            <b>{{ $outOfStockCount }}</b>
            <strong>Produk Stok Habis</strong>
            <small>Klik untuk melihat produk yang perlu diisi</small>
        </a>

        <a class="dx-stat {{ $pendingOrderCount > 0 ? 'is-warn' : 'is-clear' }}" href="{{ route('admin.orders.index', ['status' => 'menunggu']) }}">
            <div class="dx-stat-top">
                <span class="dx-stat-ic">
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
                </span>
                <span class="dx-pill">{{ $pendingOrderCount > 0 ? 'Perlu diproses' : 'Semua beres' }}</span>
            </div>
            <b>{{ $pendingOrderCount }}</b>
            <strong>Pesanan Menunggu</strong>
            <small>Klik untuk melihat pesanan baru</small>
        </a>

        <a class="dx-stat dx-stat-dark" href="{{ url('/') }}" target="_blank" rel="noopener">
            <div class="dx-stat-top">
                <span class="dx-stat-ic">
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 9l1.5-5h15L21 9" /><path d="M4 9v11h16V9" /><path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0" /><path d="M10 20v-6h4v6" /></svg>
                </span>
                <span class="dx-go"><svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9" /></svg></span>
            </div>
            <b class="dx-text-b">Lihat Toko</b>
            <strong>Tampilan pelanggan</strong>
            <small>Buka katalog seperti yang dilihat pembeli</small>
        </a>
    </div>

    {{-- ===== ALUR KERJA ===== --}}
    <section class="panel dx-flow">
        <div class="dx-flow-head">
            <div>
                <h2>Alur Kerja Admin</h2>
                <p>Empat langkah dari barang masuk sampai nota tercetak.</p>
            </div>
        </div>
        <div class="dx-steps">
            <a href="{{ route('admin.products.create') }}">
                <i>1</i>
                <span class="dx-step-ic"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg></span>
                <b>Input Barang</b>
                <small>Tambah atau ubah katalog produk aktif.</small>
            </a>
            <a href="{{ route('admin.orders.index') }}">
                <i>2</i>
                <span class="dx-step-ic"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 4h6a1 1 0 0 1 1 1v1H8V5a1 1 0 0 1 1-1Z" /><path d="M8 6H6a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-2" /><path d="m9 14 2 2 4-4" /></svg></span>
                <b>Cek Pesanan</b>
                <small>Lihat pesanan baru dari pelanggan.</small>
            </a>
            <a href="{{ route('admin.orders.index') }}">
                <i>3</i>
                <span class="dx-step-ic"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12a9 9 0 1 1-3-6.7L21 8" /><path d="M21 3v5h-5" /></svg></span>
                <b>Update Status</b>
                <small>Informasikan pesanan diproses atau siap diambil.</small>
            </a>
            <a href="{{ route('admin.orders.index') }}">
                <i>4</i>
                <span class="dx-step-ic"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9V3h12v6" /><rect x="6" y="14" width="12" height="7" rx="1" /><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" /></svg></span>
                <b>Cetak Nota</b>
                <small>Buka detail pesanan lalu cetak nota.</small>
            </a>
        </div>
    </section>
@endsection