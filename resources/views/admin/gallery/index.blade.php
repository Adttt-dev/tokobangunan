@extends('layouts.admin')

@section('page-title', 'Galeri')

@section('content')
    <div class="section-head">
        <div>
            <h2>Galeri Toko</h2>
            <p>{{ $items->total() }} foto tersimpan di galeri.</p>
        </div>
        <a class="btn" href="{{ route('admin.gallery.index', ['edit' => 1]) }}">Tambah Foto</a>
    </div>

    @if($editing)
        <section class="panel form-panel">
            <h2>Unggah Foto Galeri</h2>
            <p class="form-note">Pilih satu atau beberapa foto JPG, PNG, atau WEBP. Maksimum 2 MB per foto.</p>

            <form method="post" enctype="multipart/form-data" action="{{ route('admin.gallery.store') }}">
                @csrf

                <label>
                    Pilih Foto
                    <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" required>
                </label>

                <label>
                    Caption
                    <input name="caption" value="{{ old('caption') }}" placeholder="Contoh: Area depan toko">
                </label>

                @if($errors->any())
                    <div class="error">{{ $errors->first() }}</div>
                @endif

                <div class="form-actions">
                    <a class="btn secondary" href="{{ route('admin.gallery.index') }}">Batal</a>
                    <button class="btn">Unggah Foto</button>
                </div>
            </form>
        </section>
    @endif

    <section class="gallery-grid">
        @forelse($items as $item)
            <article>
                <img src="{{ asset('storage/'.$item->image) }}" alt="{{ $item->caption ?: 'Foto galeri toko' }}" onerror="this.closest('article').classList.add('image-missing')">
                <div>
                    <span>{{ $item->caption ?: 'Tanpa caption' }}</span>
                    <form method="post" action="{{ route('admin.gallery.destroy', $item) }}" onsubmit="return confirm('Hapus foto ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </div>
            </article>
        @empty
            <section class="empty-state">
                <b>Belum ada foto galeri</b>
                <p>Gunakan tombol Tambah Foto untuk mengunggah dokumentasi toko.</p>
            </section>
        @endforelse
    </section>

    {{ $items->links() }}
@endsection
