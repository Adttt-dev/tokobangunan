@extends('layouts.shop')

@section('title', 'Akun Saya')

@section('content')
    @php
        $fields = [$user->name, $user->email, $user->phone, $user->address, $user->avatar];
        $filled = collect($fields)->filter()->count();
        $percent = (int) round($filled / count($fields) * 100);
        $mode = $errors->any() ? 'edit' : 'view';
    @endphp

    <div class="sx-head">
        <div>
            <h1>Akun Saya</h1>
            <p>Kelola data akun, alamat, dan keamanan Anda.</p>
        </div>
        <a href="{{ url()->previous() }}" class="sx-back">
            <svg class="ic ic-sm" viewBox="0 0 24 24"><path d="M15 18l-6-6 6-6"/></svg> Kembali
        </a>
    </div>

    <form method="post" action="{{ route('shop.profile.update') }}" enctype="multipart/form-data"
          class="pf-layout" id="pfRoot" data-mode="{{ $mode }}">
        @csrf @method('PUT')

        {{-- ========== KARTU PROFIL (kiri) ========== --}}
        <aside class="pf-side">
            <div class="pf-card pf-identity">
                <div class="pf-cover"></div>
                <label class="pf-avatar-wrap" title="Ganti foto profil">
                    <span class="pf-avatar" id="pfAvatar">
                        @if($user->avatar)
                            <img src="{{ asset('storage/'.$user->avatar) }}" alt="Foto {{ $user->name }}">
                        @else
                            <b>{{ strtoupper(substr($user->name, 0, 1)) }}</b>
                        @endif
                    </span>
                    <span class="pf-cam">
                        <svg class="ic ic-sm" viewBox="0 0 24 24"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                    </span>
                    <input type="file" name="avatar" id="pfAvatarInput" accept="image/*" hidden>
                </label>

                <h2>{{ $user->name }}</h2>
                <p class="pf-email">{{ $user->email }}</p>
                <span class="pf-badge">
                    <svg class="ic ic-sm" viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg> Pelanggan
                </span>

                <div class="pf-progress">
                    <div class="pf-progress-top"><span>Kelengkapan profil</span><b>{{ $percent }}%</b></div>
                    <div class="sp-bar"><i style="width: {{ $percent }}%"></i></div>
                </div>

                <ul class="pf-meta">
                    <li>
                        <svg class="ic" viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>
                        <span>{{ $user->phone ?: 'Belum diisi' }}</span>
                    </li>
                    <li>
                        <svg class="ic" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span>{{ $user->address ?: 'Belum diisi' }}</span>
                    </li>
                </ul>

                <button type="submit" form="pfLogout" class="pf-logout">
                    <svg class="ic ic-sm" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
                    Keluar dari akun
                </button>
            </div>
        </aside>

        <div class="pf-main">

            {{-- ================= MODE LIHAT ================= --}}
            <div class="pf-view pf-main">
                <section class="pf-card pf-section">
                    <header class="pf-section-head">
                        <span><svg class="ic" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
                        <div>
                            <h2>Informasi Pribadi</h2>
                            <p>Data akun yang tersimpan saat ini.</p>
                        </div>
                        <button type="button" class="sx-btn pf-edit-btn" data-edit>
                            <svg class="ic ic-sm" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                            Edit Profil
                        </button>
                    </header>

                    <dl class="pf-info">
                        <div>
                            <dt>Nama lengkap</dt>
                            <dd>{{ $user->name }}</dd>
                        </div>
                        <div>
                            <dt>Email</dt>
                            <dd>{{ $user->email }}</dd>
                        </div>
                        <div class="pf-full">
                            <dt>Nomor WhatsApp / Telepon</dt>
                            <dd class="{{ $user->phone ? '' : 'is-empty' }}">{{ $user->phone ?: 'Belum diisi' }}</dd>
                        </div>
                        <div class="pf-full">
                            <dt>Alamat lengkap</dt>
                            <dd class="{{ $user->address ? '' : 'is-empty' }}">{{ $user->address ?: 'Belum diisi' }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="pf-card pf-section">
                    <header class="pf-section-head">
                        <span><svg class="ic" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
                        <div>
                            <h2>Keamanan</h2>
                            <p>Lindungi akun Anda dengan password yang kuat.</p>
                        </div>
                        <button type="button" class="sx-back pf-edit-btn" data-edit="password">Ganti Password</button>
                    </header>
                    <dl class="pf-info">
                        <div class="pf-full">
                            <dt>Password</dt>
                            <dd class="pf-dots">••••••••••</dd>
                        </div>
                    </dl>
                </section>
            </div>

            {{-- ================= MODE EDIT ================= --}}
            <div class="pf-edit pf-main">
                @if($errors->any())
                    <div class="sx-alert">
                        <svg class="ic" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="pf-edit-banner">
                    <svg class="ic" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                    <span>Mode edit aktif. Ubah data di bawah lalu klik <b>Simpan Perubahan</b>. Foto profil bisa diganti lewat ikon kamera.</span>
                </div>

                <section class="pf-card pf-section">
                    <header class="pf-section-head">
                        <span><svg class="ic" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
                        <div>
                            <h2>Edit Informasi Pribadi</h2>
                            <p>Data ini dipakai untuk mempercepat proses pesanan.</p>
                        </div>
                    </header>

                    <div class="pf-grid">
                        <label class="pf-label">Nama lengkap
                            <div class="sx-field">
                                <svg class="ic" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                <input name="name" value="{{ old('name', $user->name) }}" required>
                            </div>
                        </label>
                        <label class="pf-label">Email
                            <div class="sx-field">
                                <svg class="ic" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7l-10 6L2 7"/></svg>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                            </div>
                        </label>
                        <label class="pf-label pf-full">Nomor WhatsApp / Telepon
                            <div class="sx-field">
                                <svg class="ic" viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>
                                <input name="phone" value="{{ old('phone', $user->phone) }}" required>
                            </div>
                            <span class="sx-hint">Gunakan nomor aktif agar toko mudah menghubungi Anda.</span>
                        </label>
                        <label class="pf-label pf-full">Alamat lengkap
                            <textarea name="address" required>{{ old('address', $user->address) }}</textarea>
                        </label>
                    </div>
                </section>

                <section class="pf-card pf-section" id="pfPasswordSection">
                    <header class="pf-section-head">
                        <span><svg class="ic" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
                        <div>
                            <h2>Ganti Password</h2>
                            <p>Kosongkan bila tidak ingin mengganti password.</p>
                        </div>
                    </header>

                    <div class="pf-grid">
                        <label class="pf-label">Password baru
                            <div class="sx-field pf-pass">
                                <svg class="ic" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                <input type="password" name="password" minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter">
                                <button type="button" class="pf-eye" data-toggle aria-label="Tampilkan password">
                                    <svg class="ic ic-sm" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                        </label>
                        <label class="pf-label">Konfirmasi password
                            <div class="sx-field pf-pass">
                                <svg class="ic" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                <input type="password" name="password_confirmation" minlength="8" autocomplete="new-password" placeholder="Ulangi password baru">
                                <button type="button" class="pf-eye" data-toggle aria-label="Tampilkan password">
                                    <svg class="ic ic-sm" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                        </label>
                    </div>
                </section>

                <div class="pf-actions">
                    <button type="button" class="sx-back" data-cancel>Batal</button>
                    <button type="submit" class="sx-btn sx-btn-lg">
                        <svg class="ic" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </form>

    {{-- Form logout terpisah (tidak boleh nested di dalam form utama) --}}
    <form id="pfLogout" method="post" action="{{ route('shop.logout') }}" hidden>@csrf</form>

    <script>
        (function () {
            const root = document.getElementById('pfRoot');
            const avatarBox = document.getElementById('pfAvatar');
            const avatarOriginal = avatarBox.innerHTML;

            function setMode(mode, focusSelector) {
                root.dataset.mode = mode;
                if (mode === 'edit') {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    const target = root.querySelector(focusSelector || 'input[name="name"]');
                    if (target) setTimeout(() => target.focus({ preventScroll: true }), 200);
                }
            }

            // Tombol "Edit Profil" / "Ganti Password"
            root.querySelectorAll('[data-edit]').forEach(btn => {
                btn.addEventListener('click', () => {
                    setMode('edit', btn.dataset.edit === 'password' ? 'input[name="password"]' : null);
                    if (btn.dataset.edit === 'password') {
                        document.getElementById('pfPasswordSection').scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                });
            });

            // Tombol "Batal": reset form + foto kembali ke semula
            root.querySelector('[data-cancel]').addEventListener('click', () => {
                root.reset();
                avatarBox.innerHTML = avatarOriginal;
                setMode('view');
            });

            // Pratinjau foto profil sebelum disimpan
            document.getElementById('pfAvatarInput').addEventListener('change', function () {
                const file = this.files[0];
                if (!file) return;
                avatarBox.innerHTML = '';
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.alt = 'Pratinjau foto';
                avatarBox.appendChild(img);
            });

            // Tampilkan / sembunyikan password
            root.querySelectorAll('[data-toggle]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const input = btn.parentElement.querySelector('input');
                    input.type = input.type === 'password' ? 'text' : 'password';
                });
            });
        })();
    </script>
@endsection