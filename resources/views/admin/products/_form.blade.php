@extends('layouts.admin')

@section('page-title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
    <div class="section-head">
        <div>
            <h2>{{ $product->exists ? 'Edit produk' : 'Produk baru' }}</h2>
            <p>Lengkapi informasi produk yang akan tampil di katalog.</p>
        </div>
        <a class="btn secondary pd-btn" href="{{ route('admin.products.index') }}">
            <svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6" /></svg>
            Kembali
        </a>
    </div>

    <form method="post" enctype="multipart/form-data"
        action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf
        @if ($product->exists)
            @method('PUT')
        @endif

        @if ($errors->any())
            <div class="pd-alert">
                <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 8v5M12 16.5v.01" /></svg>
                <div>
                    <b>Periksa kembali isian:</b>
                    <span>{{ $errors->first() }}</span>
                </div>
            </div>
        @endif

        <div class="pd-layout">
            {{-- ===== Kolom kiri ===== --}}
            <section class="panel pd-card">
                <div class="pd-card-head">
                    <span>
                        <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                            <path d="M12 22V12" /><path d="m3.3 7 8.7 5 8.7-5" />
                        </svg>
                    </span>
                    <div>
                        <h3>Informasi Produk</h3>
                        <p>Nama, kategori, harga, dan stok.</p>
                    </div>
                </div>

                <div class="pd-grid">
                    <label class="pd-span">
                        Nama produk
                        <input name="name" value="{{ old('name', $product->name) }}" placeholder="Contoh: Semen Tiga Roda 50 kg" required>
                        @error('name') <span class="field-error">{{ $message }}</span> @enderror
                    </label>

                    <label>
                        Kategori
                        <select name="category_id">
                            <option value="">Tanpa kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </label>

                    <label>
                        Satuan
                        <input name="unit" value="{{ old('unit', $product->unit ?? 'pcs') }}" placeholder="pcs, kg, sak, dus" required>
                    </label>

                    <label>
                        Harga
                        <div class="pd-prefix">
                            <i>Rp</i>
                            <input type="number" min="0" name="price" value="{{ old('price', $product->price) }}" placeholder="15000" required>
                        </div>
                        @error('price') <span class="field-error">{{ $message }}</span> @enderror
                    </label>

                    <label>
                        Stok
                        <input type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required>
                    </label>

                    <label class="pd-span">
                        Deskripsi
                        <textarea name="description" placeholder="Jelaskan produk secara singkat">{{ old('description', $product->description) }}</textarea>
                    </label>
                </div>
            </section>

            {{-- ===== Kolom kanan ===== --}}
            <aside class="pd-side">
                <section class="panel pd-card">
                    <div class="pd-card-head">
                        <span>
                            <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="3" /><circle cx="9" cy="9" r="1.6" /><path d="m21 15-4.5-4.5L8 19" />
                            </svg>
                        </span>
                        <div>
                            <h3>Foto Produk</h3>
                            <p>JPG, PNG, atau WEBP. Maks. 2 MB.</p>
                        </div>
                    </div>

                    <div class="pd-preview" id="imgPreview">
                        @if ($product->exists && $product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="Foto {{ $product->name }}">
                        @else
                            <div>
                                <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3" /><circle cx="9" cy="9" r="1.6" /><path d="m21 15-4.5-4.5L8 19" /></svg>
                                <small>Belum ada foto</small>
                            </div>
                        @endif
                    </div>

                    <label class="pd-upload">
                        <svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" /><path d="m17 8-5-5-5 5M12 3v12" /></svg>
                        {{ $product->exists && $product->image ? 'Ganti Foto' : 'Pilih Foto' }}
                        <input type="file" name="image" id="imgInput" accept="image/jpeg,image/png,image/webp">
                    </label>
                    @error('image') <span class="field-error">{{ $message }}</span> @enderror
                </section>

                <section class="panel pd-card">
                    <label class="pd-switch">
                        <span>
                            <b>Tampilkan di katalog</b>
                            <small>Nonaktifkan untuk menyembunyikan produk dari pelanggan.</small>
                        </span>
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))>
                        <i></i>
                    </label>
                </section>

                <div class="pd-actions-bar">
                    <button class="btn pd-btn pd-save">
                        <svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 5 5L20 7" /></svg>
                        Simpan produk
                    </button>
                    <a class="btn secondary pd-btn" href="{{ route('admin.products.index') }}">Batal</a>
                </div>
            </aside>
        </div>
    </form>

    <script>
        document.getElementById('imgInput')?.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;
            const box = document.getElementById('imgPreview');
            box.innerHTML = '';
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.alt = 'Pratinjau foto';
            box.appendChild(img);
        });
    </script>
@endsection