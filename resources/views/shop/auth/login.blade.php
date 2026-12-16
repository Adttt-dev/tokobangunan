@extends('layouts.shop')

@section('title', 'Masuk')

@section('content')
    <section class="shop-auth red-auth">
        <div class="shop-auth-aside"><span>UB</span><p class="red-overline">Toko bahan bangunan</p><h1>Belanja proyek lebih <em>cepat & rapi.</em></h1><p>Masuk untuk berbelanja, memantau pesanan, atau mengelola toko sesuai peran akun.</p><ul><li><span class="material-symbols-outlined">storefront</span>Pesan dari HP, ambil kapan saja di toko</li><li><span class="material-symbols-outlined">notifications_active</span>Pantau status pesanan</li><li><span class="material-symbols-outlined">payments</span>Bayar langsung di kasir</li></ul></div>
        <form class="shop-auth-form" method="post" action="{{ route('shop.login.process') }}">@csrf<div><p class="red-overline">Akun Pelanggan</p><h1>Masuk</h1><p>Gunakan email dan password akun Anda.</p></div>@if(session('error'))<div class="shop-error">{{ session('error') }}</div>@endif<label>Email<span class="red-input"><span class="material-symbols-outlined">mail</span><input type="email" name="email" value="{{ old('email') }}" required autofocus></span></label><label>Password<span class="red-input"><span class="material-symbols-outlined">lock</span><input type="password" name="password" required></span></label><label class="remember"><input type="checkbox" name="remember"> Ingat saya</label><button>Masuk <span class="material-symbols-outlined">arrow_forward</span></button><small>Belum punya akun? <a href="{{ route('shop.register') }}">Daftar pelanggan</a></small></form>
    </section>
@endsection
