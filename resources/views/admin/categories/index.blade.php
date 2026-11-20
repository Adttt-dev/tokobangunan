@extends('layouts.admin')

@section('page-title', 'Kategori')

@section('content')
    <div class="section-head">
        <div>
            <h2>Kategori Produk</h2>
            <p>Kelompokkan katalog toko.</p>
        </div>
        <a class="btn" href="{{ route('admin.categories.create') }}">Tambah Kategori</a>
    </div>

    <section class="panel">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td><b>{{ $category->name }}</b></td>
                            <td>{{ $category->description ?: '-' }}</td>
                            <td>
                                <span class="badge {{ $category->is_active ? 'on' : 'off' }}">
                                    {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                                <form class="inline" method="post" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button>Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $categories->links() }}
    </section>
@endsection
