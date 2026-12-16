@extends('layouts.admin')

@section('page-title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
    <div class="sx-head">
        <p>{{ $category->exists ? 'Perbarui data kategori material bangunan.' : 'Buat kategori baru untuk mengelompokkan produk.' }}</p>
        <a class="sx-back" href="{{ route('admin.categories.index') }}">
            <svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6" /></svg>
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="pd-alert">
            <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 8v4M12 16h.01" /></svg>
            <div>
                <b>Periksa kembali data berikut:</b>
                @foreach ($errors->all() as $error)
                    <span>{{ $error }}</span>
                @endforeach
            </div>
        </div>
    @endif

    <form class="pd-layout" method="post"
          action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if ($category->exists)
            @method('PUT')
        @endif

        <section class="panel pd-card">
            <div class="pd-card-head">
                <span>
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="m4 7 8-4 8 4-8 4-8-4Z" /><path d="m4 12 8 4 8-4M4 17l8 4 8-4" /></svg>
                </span>
                <div>
                    <h3>Informasi Kategori</h3>
                    <p>Nama dan deskripsi kelompok material.</p>
                </div>
            </div>

            <div class="pd-grid">
                <label class="pd-span">
                    Nama Kategori
                    <input name="name" value="{{ old('name', $category->name) }}" placeholder="Contoh: Semen & Material" required>
                    @error('name') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label class="pd-span">
                    Deskripsi
                    <textarea name="description" placeholder="Jelaskan jenis produk dalam kategori ini (opsional)">{{ old('description', $category->description) }}</textarea>
                    @error('description') <span class="field-error">{{ $message }}</span> @enderror
                </label>
            </div>
        </section>

        <aside class="pd-side">
            <section class="panel pd-card">
                <label class="pd-switch">
                    <span>
                        <b>Kategori aktif</b>
                        <small>Kalau aktif, kategori tampil sebagai filter di katalog toko.</small>
                    </span>
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))>
                    <i></i>
                </label>
            </section>

            <div class="pd-actions-bar">
                <button class="btn pd-btn">
                    <svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5L20 7" /></svg>
                    {{ $category->exists ? 'Simpan Perubahan' : 'Simpan Kategori' }}
                </button>
                <a class="btn secondary" href="{{ route('admin.categories.index') }}">Batal</a>
            </div>
        </aside>
    </form>
@endsection
