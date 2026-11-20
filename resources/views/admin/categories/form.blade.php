@extends('layouts.admin')

@section('page-title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
    <section class="panel form-panel">
        <form method="post" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
            @csrf
            @if($category->exists)
                @method('PUT')
            @endif

            <label>
                Nama Kategori
                <input name="name" value="{{ old('name', $category->name) }}" required>
            </label>

            <label>
                Deskripsi
                <textarea name="description">{{ old('description', $category->description) }}</textarea>
            </label>

            <label class="check">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))>
                Kategori aktif
            </label>

            <button class="btn">Simpan Kategori</button>
        </form>
    </section>
@endsection
