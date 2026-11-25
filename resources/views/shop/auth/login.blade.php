@extends('layouts.shop')

@section('title', 'Masuk Pelanggan')

@section('content')
    <section class="shop-auth">
        <div class="shop-auth-aside"><span>UB</span><h1>Usaha Bersama 2</h1><p>Masuk untuk menyimpan pesanan dan memantau status pengambilan barang.</p></div>
        <form class="shop-auth-form" method="post" action="{{ route('shop.login.process') }}">
            @csrf
            <h1>Masuk Pelanggan</h1><p>Gunakan email dan password akun Anda.</p>
            @if(session('error'))<div class="shop-error">{{ session('error') }}</div>@endif
            <label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
            <label>Password<input type="password" name="password" required></label>
            <label class="remember"><input type="checkbox" name="remember"> Ingat saya</label>
            <button>Masuk dan Belanja</button>
            <small>Belum punya akun? <a href="{{ route('shop.register') }}">Daftar pelanggan</a></small>
        </form>
    </section>
@endsection
