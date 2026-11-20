
<div class="mb-3">
    <label class="form-label">Nama Produk</label>
    <input type="text"
           name="name"
           class="form-control"
           value="{{ old('name', $product->name ?? '') }}"
           placeholder="Masukkan nama produk"
           required>
    @error('name')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Kategori Produk</label>

    <select name="category_id" class="form-select">
        <option value="">Pilih Kategori</option>

        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                @selected(old('category_id', $product->category_id ?? '') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    @error('category_id')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi Produk</label>
    <textarea name="description"
              class="form-control"
              rows="4"
              placeholder="Masukkan deskripsi produk">{{ old('description', $product->description ?? '') }}</textarea>
    @error('description')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Harga Produk (Rp)</label>
    <input type="number"
           name="price"
           class="form-control"
           min="0"
           step="0.01"
           value="{{ old('price', $product->price ?? '') }}"
           placeholder="Contoh: 15000"
           required>
    @error('price')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Stok Produk</label>
    <input type="number"
           name="stock"
           class="form-control"
           min="0"
           value="{{ old('stock', $product->stock ?? 0) }}"
           required>
    @error('stock')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Foto Produk</label>
    <input type="file"
           name="image"
           class="form-control"
           accept=".jpg,.jpeg,.png,.webp">
    <small class="text-muted">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>

    @if(isset($product) && $product->image)
        <div class="mt-2">
            <img src="{{ asset('storage/'.$product->image) }}"
                 width="120"
                 class="rounded"
                 alt="Foto produk">
        </div>
    @endif

    @error('image')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
