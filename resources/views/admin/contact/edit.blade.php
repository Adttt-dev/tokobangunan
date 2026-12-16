@extends('layouts.admin')

@section('page-title', 'Kontak Toko')

@section('content')
    @php
        // ---- Siapkan tautan aksi otomatis dari data yang tersimpan ----
        $wa = preg_replace('/\D/', '', $contact->whatsapp ?? '');
        if (str_starts_with($wa, '0')) { $wa = '62'.substr($wa, 1); }

        $tel = preg_replace('/[^\d+]/', '', $contact->phone ?? '');

        $ig = trim($contact->instagram ?? '');
        $igUrl = $ig ? (str_starts_with($ig, 'http') ? $ig : 'https://instagram.com/'.ltrim($ig, '@/')) : null;

        $fb = trim($contact->facebook ?? '');
        $fbUrl = ($fb && str_starts_with($fb, 'http')) ? $fb : null;

        $channels = [
            ['label' => 'WhatsApp', 'value' => $contact->whatsapp, 'href' => $wa ? 'https://wa.me/'.$wa : null, 'cta' => 'Chat sekarang',
             'icon' => '<path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"/>'],
            ['label' => 'Telepon', 'value' => $contact->phone, 'href' => $tel ? 'tel:'.$tel : null, 'cta' => 'Panggil',
             'icon' => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>'],
            ['label' => 'Email', 'value' => $contact->email, 'href' => $contact->email ? 'mailto:'.$contact->email : null, 'cta' => 'Kirim email',
             'icon' => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7l-10 6L2 7"/>'],
            ['label' => 'Instagram', 'value' => $contact->instagram, 'href' => $igUrl, 'cta' => 'Buka profil',
             'icon' => '<rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.4a4 4 0 1 1-7.9 1.2 4 4 0 0 1 7.9-1.2z"/><path d="M17.5 6.5h.01"/>'],
            ['label' => 'Facebook', 'value' => $contact->facebook, 'href' => $fbUrl, 'cta' => 'Buka halaman',
             'icon' => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>'],
            ['label' => 'Google Maps', 'value' => $contact->maps_url ? 'Lokasi toko di peta' : null, 'href' => $contact->maps_url, 'cta' => 'Buka lokasi',
             'icon' => '<path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>'],
        ];

        $total = count($channels) + 1; // + alamat
        $filled = collect($channels)->filter(fn ($c) => filled($c['value']))->count() + (filled($contact->address) ? 1 : 0);
        $percent = (int) round($filled / $total * 100);
    @endphp

    <div class="section-head">
        {{-- <div>
            <h2>Kontak Toko</h2>
            <p>Informasi yang dapat dipakai pelanggan untuk menghubungi toko.</p>
        </div> --}}
        @if(! $editing)
            <a class="btn ct-btn" href="{{ route('admin.contact.edit', ['edit' => 1]) }}">
                <svg class="ic ic-sm" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                Update Kontak
            </a>
        @endif
    </div>

    @if(! $editing)
        {{-- ================= MODE LIHAT ================= --}}
        <section class="ct-hero">
            <div class="ct-hero-text">
                <span class="ct-hero-tag">
                    <svg class="ic ic-sm" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    Pusat kontak pelanggan
                </span>
                <h3>Mudahkan pelanggan menjangkau toko Anda</h3>
                <p>Semakin lengkap kanal kontak, semakin cepat pelanggan bisa bertanya dan memesan.</p>
            </div>
            <div class="ct-hero-score">
                <div class="ct-ring" style="--p: {{ $percent }}">
                    <b>{{ $percent }}%</b>
                </div>
                <small>{{ $filled }} dari {{ $total }} data terisi</small>
            </div>
        </section>

        <div class="ct-grid">
            @foreach($channels as $c)
                <article class="ct-card {{ filled($c['value']) ? '' : 'is-empty' }}">
                    <div class="ct-card-top">
                        <span class="ct-icon"><svg class="ic" viewBox="0 0 24 24">{!! $c['icon'] !!}</svg></span>
                        <span class="ct-state">{{ filled($c['value']) ? 'Aktif' : 'Kosong' }}</span>
                    </div>
                    <span class="ct-label">{{ $c['label'] }}</span>
                    <b class="ct-value">{{ filled($c['value']) ? $c['value'] : 'Belum diisi' }}</b>
                    @if($c['href'])
                        <a class="ct-action" href="{{ $c['href'] }}" target="_blank" rel="noopener">
                            {{ $c['cta'] }}
                            <svg class="ic ic-sm" viewBox="0 0 24 24"><path d="M7 17L17 7M8 7h9v9"/></svg>
                        </a>
                    @endif
                </article>
            @endforeach

            <article class="ct-card ct-address {{ filled($contact->address) ? '' : 'is-empty' }}">
                <div class="ct-card-top">
                    <span class="ct-icon"><svg class="ic" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/></svg></span>
                    <span class="ct-state">{{ filled($contact->address) ? 'Aktif' : 'Kosong' }}</span>
                </div>
                <span class="ct-label">Alamat toko</span>
                <p class="ct-value ct-text">{{ $contact->address ?: 'Belum ada alamat toko.' }}</p>
                @if($contact->maps_url)
                    <a class="ct-action" href="{{ $contact->maps_url }}" target="_blank" rel="noopener">
                        Lihat di Google Maps
                        <svg class="ic ic-sm" viewBox="0 0 24 24"><path d="M7 17L17 7M8 7h9v9"/></svg>
                    </a>
                @endif
            </article>
        </div>
    @else
        {{-- ================= MODE EDIT ================= --}}
        <form method="post" action="{{ route('admin.contact.update') }}" class="ct-form">
            @csrf
            @method('PUT')

            @if($errors->any())
                <div class="ct-alert">
                    <svg class="ic" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="ct-edit-banner">
                <svg class="ic" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                <span>Mode edit aktif. Kolom yang dikosongkan tidak akan ditampilkan ke pelanggan.</span>
            </div>

            <section class="ct-panel">
                <header class="ct-panel-head">
                    <span><svg class="ic" viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg></span>
                    <div><h3>Kontak Utama</h3><p>Kanal yang paling sering dipakai pelanggan.</p></div>
                </header>
                <div class="ct-fields">
                    <label class="ct-label-f">WhatsApp
                        <div class="sx-field">
                            <svg class="ic" viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"/></svg>
                            <input name="whatsapp" value="{{ old('whatsapp', $contact->whatsapp) }}" placeholder="08123456789">
                        </div>
                        <span class="ct-hint">Tautan chat WhatsApp dibuat otomatis dari nomor ini.</span>
                    </label>
                    <label class="ct-label-f">Telepon
                        <div class="sx-field">
                            <svg class="ic" viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>
                            <input name="phone" value="{{ old('phone', $contact->phone) }}" placeholder="0711-123456">
                        </div>
                    </label>
                    <label class="ct-label-f ct-span">Email
                        <div class="sx-field">
                            <svg class="ic" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7l-10 6L2 7"/></svg>
                            <input type="email" name="email" value="{{ old('email', $contact->email) }}" placeholder="toko@email.com">
                        </div>
                    </label>
                </div>
            </section>

            <section class="ct-panel">
                <header class="ct-panel-head">
                    <span><svg class="ic" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.4a4 4 0 1 1-7.9 1.2 4 4 0 0 1 7.9-1.2z"/><path d="M17.5 6.5h.01"/></svg></span>
                    <div><h3>Media Sosial</h3><p>Isi username atau tautan lengkap profil.</p></div>
                </header>
                <div class="ct-fields">
                    <label class="ct-label-f">Instagram
                        <div class="sx-field">
                            <svg class="ic" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.4a4 4 0 1 1-7.9 1.2 4 4 0 0 1 7.9-1.2z"/><path d="M17.5 6.5h.01"/></svg>
                            <input name="instagram" value="{{ old('instagram', $contact->instagram) }}" placeholder="@namatoko">
                        </div>
                    </label>
                    <label class="ct-label-f">Facebook
                        <div class="sx-field">
                            <svg class="ic" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                            <input name="facebook" value="{{ old('facebook', $contact->facebook) }}" placeholder="https://facebook.com/namatoko">
                        </div>
                        <span class="ct-hint">Isi dengan tautan lengkap (https://…) agar tombol aksi muncul.</span>
                    </label>
                </div>
            </section>

            <section class="ct-panel">
                <header class="ct-panel-head">
                    <span><svg class="ic" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></span>
                    <div><h3>Lokasi Toko</h3><p>Bantu pelanggan menemukan toko Anda.</p></div>
                </header>
                <div class="ct-fields">
                    <label class="ct-label-f ct-span">Google Maps URL
                        <div class="sx-field">
                            <svg class="ic" viewBox="0 0 24 24"><path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/></svg>
                            <input type="url" name="maps_url" value="{{ old('maps_url', $contact->maps_url) }}" placeholder="https://maps.google.com/...">
                        </div>
                    </label>
                    <label class="ct-label-f ct-span">Alamat
                        <textarea name="address" placeholder="Jl. ..., Kelurahan, Kecamatan, Kota">{{ old('address', $contact->address) }}</textarea>
                    </label>
                </div>
            </section>

            <div class="ct-actions">
                <a class="btn secondary ct-btn" href="{{ route('admin.contact.edit') }}">Batal</a>
                <button class="btn ct-btn ct-btn-lg">
                    <svg class="ic ic-sm" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    @endif
@endsection