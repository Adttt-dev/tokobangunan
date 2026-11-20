@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
    <section class="hero">
        <p>Selamat datang</p>
        <h2>Kelola toko dalam satu tempat.</h2>
        <span>Input barang, cek pesanan pelanggan, perbarui status, dan cetak nota.</span>
    </section>

    <div class="stats">
        <article>
            <b>{{ $productCount }}</b>
            <span>Total Produk</span>
        </article>
        <article>
            <b>{{ $categoryCount }}</b>
            <span>Total Kategori</span>
        </article>
        <article>
            <b>{{ $pendingOrderCount }}</b>
            <span>Pesanan Menunggu</span>
        </article>
        <article>
            <b>{{ $galleryCount }}</b>
            <span>Foto Galeri</span>
        </article>
    </div>

    <section class="panel">
        <h2>Alur Kerja Admin</h2>
        <div class="quick">
            <a href="{{ route('admin.products.create') }}">
                <b>1. Input Barang</b>
                <span>Tambah atau ubah katalog produk aktif.</span>
            </a>
            <a href="{{ route('admin.orders.index') }}">
                <b>2. Cek Pesanan</b>
                <span>Lihat pesanan baru dari pelanggan.</span>
            </a>
            <a href="{{ route('admin.orders.index') }}">
                <b>3. Update Status</b>
                <span>Informasikan apakah pesanan diproses atau siap diambil.</span>
            </a>
            <a href="{{ route('admin.orders.index') }}">
                <b>4. Cetak Nota</b>
                <span>Buka detail pesanan lalu cetak nota.</span>
            </a>
        </div>
    </section>
@endsection
