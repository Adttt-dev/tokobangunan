@extends('layouts.shop')

@section('title', 'Profil Saya')

@section('content')
    <div class="shop-page-head">
        <div><p>Akun pelanggan</p><h1>Profil Saya</h1></div>
    </div>

    <div class="profile-layout">
        <aside class="profile-card">
            <div class="profile-avatar">
                @if($user->avatar)<img src="{{ asset('storage/'.$user->avatar) }}" alt="Foto {{ $user->name }}">@else<span>{{ strtoupper(substr($user->name, 0, 1)) }}</span>@endif
            </div>
            <h2>{{ $user->name }}</h2>
            <p>{{ $user->email }}</p>
            <small>Kelola data akun, alamat, dan keamanan Anda.</small>
            <form method="post" action="{{ route('shop.logout') }}">@csrf<button class="profile-logout">Keluar dari akun</button></form>
        </aside>

        <form class="shop-card profile-form" method="post" action="{{ route('shop.profile.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div><h2>Informasi Pribadi</h2><p>Data ini dipakai untuk mempercepat proses pesanan.</p></div>
            @if($errors->any())<div class="shop-error">{{ $errors->first() }}</div>@endif
            <label>Foto profil<input type="file" name="avatar" accept="image/*"></label>
            <div class="form-grid">
                <label>Nama lengkap<input name="name" value="{{ old('name', $user->name) }}" required></label>
                <label>Email<input type="email" name="email" value="{{ old('email', $user->email) }}" required></label>
            </div>
            <div class="form-grid">
                <label>Nomor WhatsApp / Telepon<input name="phone" value="{{ old('phone', $user->phone) }}" required></label>
                <label>Alamat lengkap<textarea name="address" required>{{ old('address', $user->address) }}</textarea></label>
            </div>
            <hr>
            <div><h2>Ganti Password</h2><p>Kosongkan bila tidak ingin mengganti password.</p></div>
            <div class="form-grid">
                <label>Password baru<input type="password" name="password" minlength="8"></label>
                <label>Konfirmasi password<input type="password" name="password_confirmation" minlength="8"></label>
            </div>
            <button>Simpan Perubahan</button>
        </form>
    </div>
@endsection
