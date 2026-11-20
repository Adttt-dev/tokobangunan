@extends('layouts.admin')

@section('page-title', 'Profil Toko')

@section('content')
    <div class="section-head">
        <div>
            <h2>Profil Toko</h2>
            <p>Informasi utama yang mewakili toko Anda.</p>
        </div>
        <a class="btn" href="{{ route('admin.profile.edit', ['edit' => 1]) }}">Update Profil</a>
    </div>

    @if(! $editing)
        <section class="panel info-panel">
            <div class="info-grid">
                <div><span>Nama Toko</span><b>{{ $profile->name ?: '-' }}</b></div>
                <div><span>Tagline</span><b>{{ $profile->tagline ?: '-' }}</b></div>
                <div><span>Jam Operasional</span><b>{{ $profile->opening_hours ?: '-' }}</b></div>
                <div>
                    <span>Logo</span>
                    @if($profile->logo)
                        <img class="info-logo" src="{{ asset('storage/'.$profile->logo) }}" alt="Logo {{ $profile->name }}">
                    @else
                        <b>Belum diunggah</b>
                    @endif
                </div>
                <div class="info-wide">
                    <span>Deskripsi</span>
                    <p>{{ $profile->description ?: 'Belum ada deskripsi toko.' }}</p>
                </div>
                <div class="info-wide">
                    <span>Alamat</span>
                    <p>{{ $profile->address ?: 'Belum ada alamat toko.' }}</p>
                </div>
            </div>
        </section>
    @else
        <section class="panel form-panel">
            <form method="post" enctype="multipart/form-data" action="{{ route('admin.profile.update') }}">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <label>Nama Toko<input name="name" value="{{ old('name', $profile->name) }}" required></label>
                    <label>Tagline<input name="tagline" value="{{ old('tagline', $profile->tagline) }}"></label>
                    <label>Jam Operasional<input name="opening_hours" value="{{ old('opening_hours', $profile->opening_hours) }}"></label>
                    <label>Logo<input type="file" name="logo" accept="image/jpeg,image/png,image/webp"></label>
                </div>

                <label>
                    Deskripsi
                    <textarea name="description">{{ old('description', $profile->description) }}</textarea>
                </label>

                <label>
                    Alamat
                    <textarea name="address">{{ old('address', $profile->address) }}</textarea>
                </label>

                <div class="form-actions">
                    <a class="btn secondary" href="{{ route('admin.profile.edit') }}">Batal</a>
                    <button class="btn">Simpan Perubahan</button>
                </div>
            </form>
        </section>
    @endif
@endsection
