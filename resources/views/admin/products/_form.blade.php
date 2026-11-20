@extends('layouts.admin')

@section('page-title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
    <div class="section-head">
        <div>
            <h2>{{ $product->exists ? 'Edit produk' : 'Produk baru' }}</h2>
            <p>Lengkapi informasi produk yang akan tampil di katalog.</p>
        </div>
        <a class="btn secondary" href="{{ route('admin.products.index') }}">Kembali</a>
    </div>

    <section class="panel form-panel">
        <form
            method="post"
            enctype="multipart/form-data"
            action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
        >
            @csrf
            @if($product->exists)
                @method('PUT')
            @endif

            @if($errors->any())
                <div class="error">Periksa kembali isian: {{ $errors->first() }}</div>
            @endif

            <div class="form-grid">
                <label>
                    Nama produk
                    <input name="name" value="{{ old('name', $product->name) }}" placeholder="Contoh: Beras Premium 5 kg" required>
                    @error('name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </label>

                <label>
                    Kategori
                    <select name="category_id">
                        <option value="">Tanpa kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label>
                    Harga (Rp)
                    <input type="number" min="0" name="price" value="{{ old('price', $product->price) }}" placeholder="15000" required>
                    @error('price')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </label>

                <label>
                    Stok
                    <input type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required>
                </label>

                <label>
                    Satuan
                    <input name="unit" value="{{ old('unit', $product->unit ?? 'pcs') }}" placeholder="pcs, kg, dus" required>
                </label>

                <label>
                    Foto produk
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
                    <span class="hint">JPG, PNG, atau WEBP. Maksimal 2 MB.</span>
                    @error('image')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                    @if($product->exists && $product->image)
                        <span class="current-image">
                            <img src="{{ asset('storage/'.$product->image) }}" alt="Foto {{ $product->name }}">
                            Foto saat ini
                        </span>
                    @endif
                </label>
            </div>

            <label>
                Deskripsi
                <textarea name="description" placeholder="Jelaskan produk secara singkat">{{ old('description', $product->description) }}</textarea>
            </label>

            <label class="check">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))>
                Tampilkan produk di katalog
            </label>

            <div class="form-actions">
                <a class="btn secondary" href="{{ route('admin.products.index') }}">Batal</a>
                <button class="btn">Simpan produk</button>
            </div>
        </form>
    </section>
@endsection
