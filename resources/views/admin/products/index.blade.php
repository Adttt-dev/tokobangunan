@extends('layouts.admin')

@section('page-title', 'Produk')

@section('content')
    <div class="section-head">
        <div>
            <h2>Katalog Produk</h2>
            <p>Kelola produk toko.</p>
        </div>
        <a class="btn pd-btn" href="{{ route('admin.products.create') }}">
            <svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
            Tambah Produk
        </a>
    </div>

    <section class="panel pd-panel">
        <div class="pd-toolbar">
            <form class="pd-search" method="get">
                <label class="sx-field">
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" /></svg>
                    <input name="search" value="{{ request('search') }}" placeholder="Cari nama, merek, deskripsi...">
                </label>
                <select class="pd-select" name="category" aria-label="Filter kategori">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <select class="pd-select" name="stock" aria-label="Filter stok">
                    <option value="">Semua stok</option>
                    <option value="tersedia" @selected(request('stock') === 'tersedia')>Tersedia</option>
                    <option value="habis" @selected(request('stock') === 'habis')>Habis</option>
                </select>
                <button class="btn secondary">Filter</button>
                @if (request()->filled('search') || request()->filled('category') || request()->filled('stock'))
                    <a class="pd-reset" href="{{ route('admin.products.index') }}">Reset</a>
                @endif
            </form>
            <span class="pd-count">
                {{ method_exists($products, 'total') ? $products->total() : $products->count() }} produk
            </span>
        </div>

        <div class="table-wrap">
            <table class="pd-table pd-table-products">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td data-label="Produk">
                                <div class="pd-item">
                                    @if ($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                    @else
                                        <span>UB</span>
                                    @endif
                                    <div>
                                        <b>{{ $product->name }}</b>
                                        <small>
                                            {{ $product->category?->name ?? 'Tanpa kategori' }}
                                            @if ($product->brand) &middot; {{ $product->brand }} @endif
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td class="pd-price" data-label="Harga">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td data-label="Status">
                                <span class="badge od-badge {{ $product->is_active ? 'on' : 'off' }}">
                                    {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td data-label="Stok">
                                <div class="pd-stock-cell">
                                    <span class="pd-stock {{ $product->stock < 1 ? 'is-empty' : ($product->stock <= 5 ? 'is-low' : '') }}">
                                        {{ $product->stock }} {{ $product->unit }}
                                    </span>
                                    <div class="pd-stock-tools">
                                        <form class="pd-stock-inline" method="post" action="{{ route('admin.products.stock', $product) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="stock" min="0" value="{{ $product->stock }}" aria-label="Stok {{ $product->name }}">
                                            <button class="pd-stock-save" title="Simpan jumlah stok">Simpan</button>
                                        </form>
                                        <form method="post" action="{{ route('admin.products.stock', $product) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="toggle" value="1">
                                            <button class="pd-stock-toggle {{ $product->stock > 0 ? '' : 'is-on' }}">
                                                {{ $product->stock > 0 ? 'Set Habis' : 'Tandai Tersedia' }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Aksi">
                                <div class="pd-actions">
                                    <a class="pd-edit" href="{{ route('admin.products.edit', $product) }}">
                                        <svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9" /><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" /></svg>
                                        Edit
                                    </a>
                                    <form method="post" action="{{ route('admin.products.destroy', $product) }}"
                                        onsubmit="return confirm('Hapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="pd-del">
                                            <svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18" /><path d="M8 6V4h8v2" /><path d="m19 6-1 14H6L5 6" /><path d="M10 11v5M14 11v5" /></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="od-empty">
                                    <div>
                                        <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                                            <path d="M12 22V12" /><path d="m3.3 7 8.7 5 8.7-5" />
                                        </svg>
                                    </div>
                                    <b>Belum ada produk.</b>
                                    <p>Tambahkan produk pertama untuk tampil di katalog.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="od-pagination">{{ $products->links() }}</div>
    </section>
@endsection