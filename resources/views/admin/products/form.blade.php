@extends('layouts.admin')

@section('page-title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
    <section class="panel form-panel">
        <form method="post" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
            @csrf
            @if($product->exists)
                @method('PUT')
            @endif

            <div class="form-grid">
                <label>
                    Nama Produk
                    <input name="name" value="{{ old('name', $product->name) }}" required>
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
                    Harga
                    <input type="number" min="0" name="price" value="{{ old('price', $product->price) }}" required>
                </label>

                <label>
                    Stok
                    <input type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required>
                </label>

                <label>
                    Satuan
                    <input name="unit" value="{{ old('unit', $product->unit ?? 'pcs') }}" required>
                </label>

                <label>
                    Foto
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
                </label>
            </div>

            <label>
                Deskripsi
                <textarea name="description">{{ old('description', $product->description) }}</textarea>
            </label>

            <label class="check">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))>
                Produk aktif
            </label>

            @error('image')
                <p class="error">{{ $message }}</p>
            @enderror

            <button class="btn">Simpan Produk</button>
        </form>
    </section>
@endsection
