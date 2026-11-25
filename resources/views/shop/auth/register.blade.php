@extends('layouts.shop')

@section('title', 'Daftar Pelanggan')

@section('content')
    <section class="shop-auth">
        <div class="shop-auth-aside"><span>UB</span><h1>Mulai Belanja</h1><p>Buat akun pelanggan untuk memesan bahan bangunan dan mengecek status pesanan.</p></div>
        <form class="shop-auth-form" method="post" action="{{ route('shop.register.store') }}">
            @csrf
            <h1>Daftar Pelanggan</h1><p>Isi data berikut untuk membuat akun.</p>
            @if($errors->any())<div class="shop-error">{{ $errors->first() }}</div>@endif
            <label>Nama lengkap<input name="name" value="{{ old('name') }}" required></label>
            <label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
            <label>Nomor WhatsApp / Telepon<input name="phone" value="{{ old('phone') }}" required></label>
            <label>Alamat lengkap<textarea name="address" required placeholder="Nama jalan, nomor rumah, kelurahan, kecamatan, kota/kabupaten, kode pos">{{ old('address') }}</textarea></label>
            <label>Password<input type="password" name="password" minlength="8" required></label>
            <label>Konfirmasi password<input type="password" name="password_confirmation" minlength="8" required></label>
            <button>Buat Akun</button>
            <small>Sudah punya akun? <a href="{{ route('shop.login') }}">Masuk</a></small>
        </form>
    </section>
@endsection
