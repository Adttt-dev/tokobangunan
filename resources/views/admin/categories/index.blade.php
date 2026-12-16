@extends('layouts.admin')

@section('page-title', 'Kategori')

@section('content')
    <div class="section-head">
        <div>
            <h2>Kategori Material</h2>
            <p>Kelompokkan produk agar katalog lebih mudah ditelusuri.</p>
        </div>
        <a class="btn pd-btn" href="{{ route('admin.categories.create') }}">
            <svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
            Tambah Kategori
        </a>
    </div>

    <section class="panel pd-panel">
        <div class="pd-toolbar">
            <form class="pd-search" method="get">
                <label class="sx-field">
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" /></svg>
                    <input name="search" value="{{ request('search') }}" placeholder="Cari kategori...">
                </label>
                <button class="btn secondary">Cari</button>
                @if (request('search'))
                    <a class="pd-reset" href="{{ route('admin.categories.index') }}">Reset</a>
                @endif
            </form>
            <span class="pd-count">
                {{ method_exists($categories, 'total') ? $categories->total() : $categories->count() }} kategori
            </span>
        </div>

        <div class="table-wrap">
            <table class="pd-table pd-table-categories">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Jumlah Produk</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td data-label="Kategori">
                                <div class="pd-item">
                                    <span class="pd-cat-mark">{{ strtoupper(mb_substr($category->name, 0, 2)) }}</span>
                                    <div>
                                        <b>{{ $category->name }}</b>
                                        <small>{{ $category->description ?: 'Tanpa deskripsi' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Jumlah Produk">
                                <a class="pd-count-link" href="{{ route('admin.products.index', ['category' => $category->id]) }}">
                                    {{ $category->products_count }} produk
                                </a>
                            </td>
                            <td data-label="Status">
                                <span class="badge od-badge {{ $category->is_active ? 'on' : 'off' }}">
                                    {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td data-label="Aksi">
                                <div class="pd-actions">
                                    <a class="pd-edit" href="{{ route('admin.categories.edit', $category) }}">
                                        <svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9" /><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" /></svg>
                                        Edit
                                    </a>
                                    <form method="post" action="{{ route('admin.categories.destroy', $category) }}"
                                        onsubmit="return confirm('Hapus kategori ini? Produk terkait akan menjadi tanpa kategori.')">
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
                            <td colspan="4">
                                <div class="od-empty">
                                    <div>
                                        <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="m4 7 8-4 8 4-8 4-8-4Z" /><path d="m4 12 8 4 8-4M4 17l8 4 8-4" />
                                        </svg>
                                    </div>
                                    <b>Belum ada kategori.</b>
                                    <p>Tambahkan kategori pertama untuk mengelompokkan produk.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="od-pagination">{{ $categories->links() }}</div>
    </section>
@endsection
