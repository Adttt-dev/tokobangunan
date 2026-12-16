@extends('layouts.admin')

@section('page-title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
    <div class="sx-head">
        <p>{{ $product->exists ? 'Perbarui data produk yang tampil di katalog.' : 'Isi data produk baru untuk ditampilkan di katalog toko.' }}</p>
        <a class="sx-back" href="{{ route('admin.products.index') }}">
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

    <form class="pd-layout" method="post" enctype="multipart/form-data"
          action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf
        @if ($product->exists)
            @method('PUT')
        @endif

        {{-- ===== KIRI: informasi produk ===== --}}
        <section class="panel pd-card">
            <div class="pd-card-head">
                <span>
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" /><path d="M12 22V12" /><path d="m3.3 7 8.7 5 8.7-5" /></svg>
                </span>
                <div>
                    <h3>Informasi Produk</h3>
                    <p>Kategori, merek, spesifikasi, harga, stok, dan deskripsi barang.</p>
                </div>
            </div>

            <div class="pd-grid">
                <label class="pd-span">
                    Nama Produk
                    <input name="name" value="{{ old('name', $product->name) }}" placeholder="Contoh: Semen Tiga Roda 50 kg" required>
                    @error('name') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Kategori
                    <select name="category_id">
                        <option value="">Tanpa kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Merek
                    <input name="brand" value="{{ old('brand', $product->brand) }}" placeholder="Contoh: Tiga Roda">
                    @error('brand') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Spesifikasi / Ukuran
                    <input name="specification" value="{{ old('specification', $product->specification) }}" placeholder="Contoh: 50 kg / 10 mm / 4 meter">
                    @error('specification') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Harga
                    <div class="pd-prefix">
                        <i>Rp</i>
                        <input type="number" min="0" name="price" value="{{ old('price', $product->price) }}" placeholder="0" required>
                    </div>
                    @error('price') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Stok
                    <input type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required>
                    @error('stock') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Satuan
                    <input name="unit" list="unit-list" value="{{ old('unit', $product->unit ?? 'pcs') }}" required>
                    <datalist id="unit-list">
                        @foreach (['pcs', 'sak', 'kg', 'batang', 'lembar', 'meter', 'liter', 'kaleng', 'dus', 'roll', 'set'] as $u)
                            <option value="{{ $u }}"></option>
                        @endforeach
                    </datalist>
                    @error('unit') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label class="pd-span">
                    Deskripsi
                    <textarea name="description" placeholder="Ukuran, merek, kegunaan, dll. (opsional)">{{ old('description', $product->description) }}</textarea>
                    @error('description') <span class="field-error">{{ $message }}</span> @enderror
                </label>
            </div>
        </section>

        {{-- ===== KANAN: foto, status, simpan ===== --}}
        <aside class="pd-side">
            <section class="panel pd-card">
                <div class="pd-card-head">
                    <span>
                        <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3" /><circle cx="9" cy="9" r="1.6" /><path d="m21 15-4.5-4.5L8 19" /></svg>
                    </span>
                    <div>
                        <h3>Foto Produk</h3>
                        <p>JPG, PNG, atau WEBP.</p>
                    </div>
                </div>

                <div class="pd-preview" id="pdPreview">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                        <div>
                            <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3" /><circle cx="9" cy="9" r="1.6" /><path d="m21 15-4.5-4.5L8 19" /></svg>
                            <small>Belum ada foto</small>
                        </div>
                    @endif
                </div>

                <label class="pd-upload">
                    <svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5" /><path d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3" /></svg>
                    <span id="pdFileName">{{ $product->image ? 'Ganti foto' : 'Pilih foto' }}</span>
                    <input type="file" id="pdImage" name="image" accept="image/jpeg,image/png,image/webp">
                </label>
                @error('image') <p class="field-error" style="margin:10px 0 0">{{ $message }}</p> @enderror
            </section>

            <section class="panel pd-card">
                <label class="pd-switch">
                    <span>
                        <b>Produk aktif</b>
                        <small>Kalau aktif, produk tampil di katalog dan bisa dipesan pelanggan.</small>
                    </span>
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))>
                    <i></i>
                </label>
            </section>

            <div class="pd-actions-bar">
                <button class="btn pd-btn">
                    <svg class="ic ic-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5L20 7" /></svg>
                    {{ $product->exists ? 'Simpan Perubahan' : 'Simpan Produk' }}
                </button>
                <a class="btn secondary" href="{{ route('admin.products.index') }}">Batal</a>
            </div>
        </aside>
    </form>

    <script>
        document.getElementById('pdImage').addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;
            document.getElementById('pdFileName').textContent = file.name;
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('pdPreview').innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
            };
            reader.readAsDataURL(file);
        });
    </script>
@endsection