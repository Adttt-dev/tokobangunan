@extends('layouts.shop')

@section('title', 'Masuk')

@section('content')
    <section class="shop-auth">
        <div class="shop-auth-aside"><span>UB</span><h1>Usaha Bersama 2</h1><p>Masuk untuk berbelanja, memantau pesanan, atau mengelola toko sesuai peran akun.</p></div>
        <form class="shop-auth-form" method="post" action="{{ route('shop.login.process') }}">
            @csrf
            <h1>Masuk</h1><p>Gunakan email dan password akun Anda.</p>
            @if(session('error'))<div class="shop-error">{{ session('error') }}</div>@endif
            <label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
            <label>Password<input type="password" name="password" required></label>
            <label class="remember"><input type="checkbox" name="remember"> Ingat saya</label>
            <button>Masuk</button>
            <small>Belum punya akun? <a href="{{ route('shop.register') }}">Daftar pelanggan</a></small>
        </form>
    </section>
@endsection
