@extends('layouts.admin')

@section('page-title', 'Kontak Toko')

@section('content')
    <div class="section-head">
        <div>
            <h2>Kontak Toko</h2>
            <p>Informasi yang dapat dipakai pelanggan untuk menghubungi toko.</p>
        </div>
        <a class="btn" href="{{ route('admin.contact.edit', ['edit' => 1]) }}">Update Kontak</a>
    </div>

    @if(! $editing)
        <section class="panel info-panel">
            <div class="info-grid">
                <div><span>WhatsApp</span><b>{{ $contact->whatsapp ?: '-' }}</b></div>
                <div><span>Telepon</span><b>{{ $contact->phone ?: '-' }}</b></div>
                <div><span>Email</span><b>{{ $contact->email ?: '-' }}</b></div>
                <div><span>Instagram</span><b>{{ $contact->instagram ?: '-' }}</b></div>
                <div><span>Facebook</span><b>{{ $contact->facebook ?: '-' }}</b></div>
                <div>
                    <span>Google Maps</span>
                    @if($contact->maps_url)
                        <a class="info-link" href="{{ $contact->maps_url }}" target="_blank" rel="noopener">Buka lokasi</a>
                    @else
                        <b>-</b>
                    @endif
                </div>
                <div class="info-wide">
                    <span>Alamat</span>
                    <p>{{ $contact->address ?: 'Belum ada alamat toko.' }}</p>
                </div>
            </div>
        </section>
    @else
        <section class="panel form-panel">
            <form method="post" action="{{ route('admin.contact.update') }}">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <label>WhatsApp<input name="whatsapp" value="{{ old('whatsapp', $contact->whatsapp) }}"></label>
                    <label>Telepon<input name="phone" value="{{ old('phone', $contact->phone) }}"></label>
                    <label>Email<input type="email" name="email" value="{{ old('email', $contact->email) }}"></label>
                    <label>Instagram<input name="instagram" value="{{ old('instagram', $contact->instagram) }}"></label>
                    <label>Facebook<input name="facebook" value="{{ old('facebook', $contact->facebook) }}"></label>
                    <label>Google Maps URL<input type="url" name="maps_url" value="{{ old('maps_url', $contact->maps_url) }}"></label>
                </div>

                <label>
                    Alamat
                    <textarea name="address">{{ old('address', $contact->address) }}</textarea>
                </label>

                <div class="form-actions">
                    <a class="btn secondary" href="{{ route('admin.contact.edit') }}">Batal</a>
                    <button class="btn">Simpan Perubahan</button>
                </div>
            </form>
        </section>
    @endif
@endsection
