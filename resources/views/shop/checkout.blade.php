@extends('layouts.shop')

@section('title', 'Checkout')

@section('content')
    <div class="sx-head">
        <div>
            <h1>Checkout</h1>
            <p>Konfirmasi pesanan Anda.</p>
        </div>
        <a class="sx-back" href="{{ route('shop.cart') }}">
            <svg class="ic ic-sm" viewBox="0 0 24 24"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
            Kembali ke Keranjang
        </a>
    </div>

    <div class="sx-steps" aria-label="Langkah pemesanan">
        <div class="sx-step done">
            <i><svg class="ic ic-sm" viewBox="0 0 24 24"><path d="m5 12 5 5L20 7"/></svg></i><span>Keranjang</span>
        </div>
        <hr>
        <div class="sx-step now"><i>2</i><span>Data Pengambilan</span></div>
        <hr>
        <div class="sx-step"><i>3</i><span>Pesanan Dibuat</span></div>
    </div>

    <div class="sx-layout">
        <form class="sx-card sx-form" method="post" action="{{ route('shop.checkout.store') }}">
            @csrf

            <div class="sx-section">
                <div class="sx-section-title">
                    <span><svg class="ic" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg></span>
                    <div>
                        <h2>Pemesan</h2>
                        <p>Akun yang sedang masuk.</p>
                    </div>
                </div>
                <div class="sx-customer">
                    <div class="sx-avatar">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</div>
                    <div>
                        <b>{{ $user->name }}</b>
                        <small>{{ $user->email }}</small>
                    </div>
                </div>
            </div>

            <div class="sx-section">
                <div class="sx-section-title">
                    <span><svg class="ic" viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
                    <div>
                        <h2>Data Pengambilan</h2>
                        <p>Kontak dan alamat disimpan ke profil agar pesanan berikutnya lebih cepat.</p>
                    </div>
                </div>

                <label class="sx-label">Nomor WhatsApp / Telepon
                    <span class="sx-field">
                        <svg class="ic" viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
                        <input name="customer_phone" value="{{ old('customer_phone', $user->phone) }}"
                            placeholder="Contoh: 0812 3456 7890" required>
                    </span>
                </label>

                <label class="sx-label">Alamat lengkap
                    <textarea name="customer_address" required
                        placeholder="Nama jalan, nomor rumah, kelurahan, kecamatan, kota/kabupaten, kode pos">{{ old('customer_address', $user->address) }}</textarea>
                </label>

                @if ($errors->any())
                    <div class="sx-alert">
                        <svg class="ic" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 8v5"/><path d="M12 16.5v.01"/></svg>
                        {{ $errors->first() }}
                    </div>
                @endif

                <button class="sx-btn sx-btn-lg sx-btn-block">
                    <svg class="ic ic-sm" viewBox="0 0 24 24"><path d="m5 12 5 5L20 7"/></svg>
                    Pesan Sekarang
                </button>
            </div>
        </form>

        <aside class="sx-card sx-summary">
            <h2>Ringkasan Pesanan</h2>

            <div class="sx-order-items">
                @foreach ($items as $item)
                    <div class="sx-order-item">
                        <div class="sx-line-img">
                            @if ($item['product']->image)
                                <img src="{{ asset('storage/' . $item['product']->image) }}" alt="{{ $item['product']->name }}">
                            @else
                                <span>UB</span>
                            @endif
                        </div>
                        <div>
                            <b>{{ $item['product']->name }}</b>
                            <small>× {{ $item['quantity'] }}</small>
                        </div>
                        <strong>Rp {{ number_format($item['product']->price * $item['quantity'], 0, ',', '.') }}</strong>
                    </div>
                @endforeach
            </div>

            <div class="sx-row total">
                <span>Total</span>
                <b>Rp {{ number_format($total, 0, ',', '.') }}</b>
            </div>

            <div class="sx-note">
                <svg class="ic" viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18"/></svg>
                <span>Bayar langsung di toko saat mengambil pesanan.</span>
            </div>
        </aside>
    </div>
@endsection