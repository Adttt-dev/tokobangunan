# Instruksi Redesain Tampilan — Usaha Bersama 2 (Khusus Frontend)

> **Untuk OpenCode / AI coding agent.** Baca seluruh dokumen ini sebelum mengubah file apa pun.
> Tugas: **ubah tampilan (HTML/Blade/CSS) agar mirip file referensi desain**, **tanpa mengubah logic apa pun**.

---

## 0. ATURAN UTAMA (WAJIB, TIDAK BOLEH DILANGGAR)

### 0.1 Yang BOLEH diubah
- Markup HTML / template **Blade** (struktur tag, class CSS, urutan elemen visual).
- Class Tailwind / CSS, konfigurasi tema Tailwind, font, ikon.
- Layout, spacing, warna (sesuai token di bawah), tipografi, komponen visual.
- Menambah elemen **murni dekoratif/statis** (ikon, garis, badge teks statis, lingkaran dekoratif).

### 0.2 Yang DILARANG diubah
- **Routes** (`routes/*.php`), **Controller**, **Model**, **Migration**, **Seeder**, **Middleware**, **Policy**, **Request/Validation**, **Service**, config aplikasi.
- Nama route, URL, HTTP method, `action` form, `@csrf`, `@method`, nama field `name="..."`, nilai `value`, dan `id` / `data-*` / `wire:*` / `x-*` / `hx-*` yang dipakai JavaScript atau backend.
- Direktif & variabel Blade yang sudah ada (`@foreach`, `@if`, `@auth`, `{{ $product->name }}`, `route('...')`, `old()`, `$errors`, dll.). **Pertahankan semuanya**, hanya pindahkan ke struktur visual baru.
- Perhitungan harga, subtotal, total, status pesanan, stok, otorisasi, session, flash message, validasi.
- File JavaScript yang berisi logic (tambah ke keranjang, ubah qty, hapus item, checkout, dll.). Jangan ditulis ulang. Jika JS memilih elemen lewat class/id, **pertahankan class/id tersebut** pada elemen baru.

### 0.3 Jangan menambah fitur baru
File referensi adalah **mockup statis** dan berisi elemen/skrip tiruan (data contoh, filter kategori tiruan, toast tiruan, badge hitungan tiruan, dll.).
- **Jika fitur itu SUDAH ada di aplikasi** → pertahankan logic aslinya, hanya ganti tampilannya.
- **Jika fitur itu BELUM ada di aplikasi** → **jangan dibuat logic-nya**. Pilih salah satu: (a) hilangkan elemennya, atau (b) tampilkan sebagai elemen statis non-interaktif **hanya jika** tidak menyesatkan pengguna (lihat tabel §9).
- **Jangan menyalin data contoh** (nama produk, harga, ID pesanan, jumlah badge) dari mockup. Selalu pakai data dari variabel Blade yang sudah ada.

### 0.4 Cara bekerja
1. Pelajari struktur proyek, temukan view untuk: Katalog, Keranjang, Pesanan Saya, Login, layout utama (navbar/footer).
2. Catat dulu **semua variabel, route, form, id/class yang dipakai JS** di tiap view (buat daftar singkat di catatan kerja).
3. Terapkan tampilan baru, **pertahankan item pada daftar catatan itu**.
4. Setelah selesai: jalankan `git diff` dan pastikan **tidak ada perubahan** di folder `app/`, `routes/`, `database/`, `config/` (kecuali bila memang harus menambah file konfigurasi Tailwind/Vite — lihat §2).
5. Uji manual: login, cari produk, tambah ke keranjang, ubah qty, hapus, buat pesanan, lihat pesanan, logout — semua harus berfungsi persis seperti sebelumnya.

---

## 1. File Referensi

Letakkan keempat file mockup di `docs/design-reference/` lalu baca langsung (jangan hanya mengandalkan ringkasan ini):

| File | Halaman | Target view di aplikasi |
|---|---|---|
| `code_01277e.html` | **Katalog** | halaman `/` |
| `code_fbbfea.html` | **Keranjang** | halaman `/cart` |
| `code_1.html` | **Pesanan Saya** | halaman `/orders` |
| `code.html` | **Masuk (Login)** | halaman login |

> Catatan: gambar `data:...base64` dan URL `lh3.googleusercontent.com` di mockup hanyalah placeholder. **Pakai gambar produk asli dari aplikasi** (`$product->image` / accessor yang sudah ada). Jangan hotlink URL googleusercontent.

Semua mockup memakai **layout shell yang sama**: Navbar → Main → Footer (+ tab bar mobile). Jadikan itu **satu layout Blade** (atau perbarui layout yang ada) dan gunakan ulang.

---

## 2. Setup Tema (Tailwind + Font + Ikon)

### 2.1 Tailwind
Mockup memakai Tailwind. Gunakan cara Tailwind yang **sudah dipakai proyek** (Vite/Mix/CDN). Jangan mengganti sistem build. Tambahkan `extend` berikut ke `tailwind.config.js` (atau blok `tailwind.config` bila memakai CDN). **Nama token harus sama persis** karena class di mockup memakainya (`bg-navy-950`, `text-gold-700`, `p-space-4`, `font-h3`, `text-h2`, dst.).

```js
// tailwind.config.js — bagian theme.extend
colors: {
  'navy-950': '#0A1120', 'navy-900': '#0F1B30', 'navy-800': '#14274A',
  'navy-700': '#1E3558', 'navy-600': '#33496B', 'navy-500': '#5B6E8C',
  'navy-300': '#A9B6CB', 'navy-200': '#D5DCE8', 'navy-100': '#E8ECF3', 'navy-50': '#F4F6FA',
  'gold-700': '#8A6A0E', 'gold-600': '#B08A14', 'gold-500': '#C9A227',
  'gold-400': '#E0BB45', 'gold-100': '#FBF3D5',
  'accent': '#C9A227', 'on-accent': '#0A1120',
  'success': '#0E6B3F', 'on-success': '#FFFFFF', 'success-bg': '#E3F6EC', 'on-success-bg': '#0E6B3F',
  'danger': '#B4232F', 'on-danger': '#FFFFFF', 'danger-bg': '#FDE8EA', 'on-danger-bg': '#B4232F',
  'warning': '#8A5A00', 'on-warning': '#FFFFFF', 'warning-bg': '#FEF3D7', 'on-warning-bg': '#8A5A00',
  'info': '#1D4F9C', 'on-info': '#FFFFFF', 'info-bg': '#E5EEFB', 'on-info-bg': '#1D4F9C',
  'primary': '#0F1B30', 'on-primary': '#FFFFFF',
  'secondary': '#14274A', 'on-secondary': '#FFFFFF',
  'surface': '#FFFFFF', 'on-surface': '#0F1B30',
  'surface-variant': '#E8ECF3', 'on-surface-variant': '#33496B',
  'background': '#F4F6FA', 'on-background': '#0F1B30',
  'outline': '#D5DCE8', 'text-muted': '#5B6E8C',
},
borderRadius: { 'sm': '8px', 'DEFAULT': '12px', 'md': '12px', 'lg': '16px', 'xl': '24px', 'full': '999px' },
spacing: {
  'space-1': '4px', 'space-2': '8px', 'space-3': '12px', 'space-4': '16px',
  'space-5': '24px', 'space-6': '32px', 'space-7': '48px', 'space-8': '64px',
},
fontFamily: {
  'display': ['"Plus Jakarta Sans"', 'sans-serif'], 'h1': ['"Plus Jakarta Sans"', 'sans-serif'],
  'h2': ['"Plus Jakarta Sans"', 'sans-serif'],      'h3': ['"Plus Jakarta Sans"', 'sans-serif'],
  'body': ['"Inter"', 'sans-serif'], 'small': ['"Inter"', 'sans-serif'], 'overline': ['"Inter"', 'sans-serif'],
},
fontSize: {
  'display':        ['48px', { lineHeight: '1.1', letterSpacing: '-0.02em',  fontWeight: '800' }],
  'display-mobile': ['32px', { lineHeight: '1.1', letterSpacing: '-0.02em',  fontWeight: '800' }],
  'h1':             ['32px', { lineHeight: '1.2', letterSpacing: '-0.015em', fontWeight: '700' }],
  'h1-mobile':      ['26px', { lineHeight: '1.2', letterSpacing: '-0.015em', fontWeight: '700' }],
  'h2':             ['22px', { lineHeight: '1.3', letterSpacing: '-0.01em',  fontWeight: '700' }],
  'h3':             ['17px', { lineHeight: '1.4', letterSpacing: '0em',      fontWeight: '600' }],
  'body':           ['15px', { lineHeight: '1.6', letterSpacing: '0em',      fontWeight: '400' }],
  'small':          ['13px', { lineHeight: '1.5', letterSpacing: '0em',      fontWeight: '500' }],
  'overline':       ['12px', { lineHeight: '1.2', letterSpacing: '0.12em',   fontWeight: '700' }],
},
transitionDuration: { 'button-press': '180ms', 'card-hover': '250ms', 'cart-feedback': '400ms', 'page-enter': '300ms' },
transitionTimingFunction: {
  'button-press': 'ease', 'card-hover': 'ease-out',
  'cart-feedback': 'cubic-bezier(0.2, 0, 0, 1)', 'page-enter': 'ease-out',
},
```

Plugin yang dipakai mockup: `@tailwindcss/forms` dan `@tailwindcss/container-queries`. Pasang bila belum ada.
Pastikan `content` Tailwind mencakup semua file Blade (`./resources/views/**/*.blade.php`).

> Menambah konfigurasi Tailwind/font ini **bukan perubahan logic** dan diperbolehkan. Jangan menyentuh hal lain di tooling.

### 2.2 Font & ikon
Tambahkan di `<head>` layout utama:

```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
```

CSS global (di file CSS utama / `<style>` layout):

```css
.material-symbols-outlined {
  display: inline-block; width: 1em; height: 1em; line-height: 1 !important;
  box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle;
}
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after { transition-duration: .01ms !important; animation-duration: .01ms !important; }
}
```

Ganti semua ikon lama (SVG/FontAwesome/dll.) dengan **Material Symbols Outlined**:
`storefront` (katalog), `shopping_cart`, `inventory_2` (pesanan), `logout`, `login`, `search`, `delete`, `arrow_back`, `arrow_forward`, `arrow_downward`, `chevron_right`, `verified_user`, `call`, `location_on`, `schedule`, `chat`, `mail`, `lock`, `visibility`/`visibility_off`, `notifications_active`, `payments`, `inventory`, `apps`, `check_circle`, `person`.

`<body>`: `class="bg-background text-on-background font-body antialiased"`.

---

## 3. Design Language (ringkas)

- **Warna:** navy gelap + emas. Emas hanya untuk aksi utama, penekanan kecil, ikon aksen. Latar halaman `bg-background` (#F4F6FA), kartu putih `bg-surface`.
- **Tombol utama:** `bg-gradient-to-br from-gold-500 to-gold-600 text-on-accent font-semibold rounded-md` (teks **navy**, bukan putih), hover `-translate-y-0.5`, fokus `ring-4 ring-gold-500/40`.
- **Tombol sekunder:** `bg-surface border border-outline text-navy-900 rounded-md hover:border-gold-500`.
- **Kartu:** `bg-surface rounded-lg border border-navy-100 shadow-sm`, hover `shadow-md border-outline`.
- **Input:** `h-12 rounded-md border border-outline bg-surface focus:border-gold-500 focus:ring-4 focus:ring-gold-500/20`, ikon di kiri (`pl-11`).
- **Badge status (pill):** `h-7 px-space-3 rounded-full` + titik 6px + teks `font-small font-semibold`.
- **Angka/harga:** selalu `tabular-nums`. Format harga **tetap memakai helper/format yang sudah ada** di aplikasi.
- **Container:** `max-w-6xl mx-auto px-space-4 md:px-space-5`.
- **Responsif:** mobile pakai bottom tab bar; kartu produk 2 kolom di mobile, 3 di `md`, 4 di `lg`.

---

## 4. Layout Bersama (Navbar, Footer, Tab Mobile)

Terapkan di layout utama. **Pertahankan** semua `route()`, `@auth/@guest`, dan form logout aslinya.

### 4.1 Navbar (`<header>`)
```html
<header class="sticky top-0 z-40 bg-navy-950 border-b border-navy-800">
  <div class="max-w-6xl mx-auto px-space-4 md:px-space-5 h-16 md:h-[72px] flex items-center justify-between gap-space-4">
    <!-- Logo -> link ke katalog (route yang sudah ada) -->
    <a href="{{ /* route katalog yang ada */ }}" class="flex items-center gap-space-3 rounded-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-500">
      <span class="w-10 h-10 rounded-md bg-gradient-to-br from-gold-500 to-gold-600 text-on-accent font-display text-h3 font-extrabold flex items-center justify-center shadow-md">UB</span>
      <span class="font-display text-h3 font-extrabold text-on-primary tracking-wide">USAHA BERSAMA 2</span>
    </a>

    <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-space-6">
      <!-- Item AKTIF -->
      <a href="…" aria-current="page" class="inline-flex items-center gap-space-2 py-space-2 text-on-primary border-b-2 border-gold-500 font-small text-small font-semibold">
        <span class="material-symbols-outlined text-lg text-gold-400" aria-hidden="true">storefront</span><span>Katalog</span>
      </a>
      <!-- Item NON-AKTIF -->
      <a href="…" class="inline-flex items-center gap-space-2 py-space-2 text-navy-300 hover:text-on-primary transition-colors duration-button-press font-small text-small font-medium">
        <span class="material-symbols-outlined text-lg" aria-hidden="true">inventory_2</span><span>Pesanan</span>
      </a>
      <!-- Keranjang + badge jumlah (hanya jika aplikasi sudah punya jumlah item keranjang; gunakan variabelnya) -->
      <a href="…" class="relative inline-flex items-center gap-space-2 py-space-2 text-navy-300 hover:text-on-primary font-small text-small font-medium">
        <span class="material-symbols-outlined text-lg" aria-hidden="true">shopping_cart</span><span>Keranjang</span>
        <span role="status" class="inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full bg-accent text-on-accent font-overline text-overline font-bold tabular-nums">{{ /* jumlah item yang sudah ada */ }}</span>
      </a>
      <!-- Keluar: PERTAHANKAN mekanisme asli (form POST + @csrf atau link). Hanya ganti tampilan -->
      <button type="submit" class="inline-flex items-center gap-space-2 py-space-2 text-navy-300 hover:text-on-primary font-small text-small font-medium">
        <span class="material-symbols-outlined text-lg" aria-hidden="true">logout</span><span>Keluar</span>
      </button>
    </nav>
  </div>
</header>
```
- Item aktif ditentukan dengan helper yang sudah ada (mis. `request()->routeIs(...)`).
- Untuk **tamu** (belum login) tampilkan: Katalog, Keranjang (jika memang dapat diakses), **Masuk** (link teks) dan **Daftar** (tombol emas `h-10 px-space-4 rounded-md bg-gradient-to-br from-gold-500 to-gold-600 text-on-accent`) — **hanya jika route daftar sudah ada**; jika belum, jangan tampilkan.
- Badge keranjang: bila aplikasi **belum** menyediakan jumlah item, **jangan menambah query/logic baru**; hilangkan badge.

### 4.2 Footer
```html
<footer class="bg-navy-950 text-navy-300 border-t border-navy-800 pb-20 md:pb-0">
  <div class="max-w-6xl mx-auto px-space-4 md:px-space-5 py-space-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-space-5">
    <div class="flex flex-col gap-space-2">
      <div class="flex items-center gap-space-3">
        <span class="w-8 h-8 rounded-sm bg-gradient-to-br from-gold-500 to-gold-600 text-on-accent font-display text-small font-extrabold flex items-center justify-center">UB</span>
        <span class="font-display text-h3 font-extrabold text-on-primary">USAHA BERSAMA 2</span>
      </div>
      <p class="font-small text-small text-navy-300">Jl. DI Panjaitan, Plaju, Palembang · Senin–Sabtu, 07.30–17.00 WIB</p>
    </div>
    <div class="flex flex-wrap items-center gap-space-5 font-small text-small">
      <a href="https://wa.me/628388239399" class="hover:text-gold-400 transition-colors tabular-nums">WhatsApp: 0838-8239-399</a>
      <a href="tel:071182829292" class="hover:text-gold-400 transition-colors tabular-nums">Tel: 0711-8282-9292</a>
      <span>© 2026 Usaha Bersama 2</span>
    </div>
  </div>
</footer>
```
> Alamat/jam/nomor kontak: **pakai nilai yang sudah ada di aplikasi** (config/setting/teks sekarang) bila ada. Teks di atas hanya contoh dari mockup. Jika sebelumnya nomor WhatsApp/Tel di hero menampilkan `8388239399` / `828292992`, **pertahankan nilai aslinya**.

### 4.3 Tab Bar Mobile
```html
<nav aria-label="Navigasi Mobile" class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-navy-950 border-t border-navy-800 grid grid-cols-4 h-16">
  <a href="…" class="flex flex-col items-center justify-center gap-1 text-gold-400"> <!-- aktif: text-gold-400, non-aktif: text-navy-300 -->
    <span class="material-symbols-outlined text-xl" aria-hidden="true">storefront</span>
    <span class="font-overline text-overline">Katalog</span>
  </a>
  <!-- Keranjang (shopping_cart), Pesanan (inventory_2), Keluar/Akun (logout / person) -->
</nav>
```
Wrapper halaman: `<div class="min-h-screen flex flex-col pb-24 md:pb-0">` dan `<main class="flex-1 …">`.

---

## 5. Halaman Katalog (`code_01277e.html`)

Urutan seksi di `<main class="flex-1 max-w-6xl w-full mx-auto px-space-4 md:px-space-5 py-space-5 md:py-space-6 flex flex-col gap-space-6">`:

### 5.1 Hero
```html
<section class="relative overflow-hidden rounded-xl bg-gradient-to-br from-navy-900 to-navy-800 p-space-5 md:p-space-7 text-on-primary">
  <div class="pointer-events-none absolute -right-16 -top-16 w-72 h-72 rounded-full border-[24px] border-gold-500/10" aria-hidden="true"></div>
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-6 items-center relative z-10">
    <div class="lg:col-span-7 flex flex-col items-start gap-space-4">
      <!-- pill -->
      <span class="inline-flex items-center gap-space-2 h-8 px-space-3 rounded-full bg-gold-500/15 border border-gold-500/35 text-gold-400 font-small text-small font-semibold">
        <span class="material-symbols-outlined text-base">verified_user</span><span>Toko bahan bangunan terpercaya</span>
      </span>
      <h1 class="font-display text-display-mobile md:text-display text-on-primary text-balance">
        Belanja kebutuhan proyek <span class="text-gold-400">tanpa ribet.</span>
      </h1>
      <p class="font-body text-body text-navy-300 max-w-lg text-pretty">Pilih barang, masukkan keranjang, lalu pesan untuk diambil dan dibayar langsung di toko. Stok jelas, harga transparan.</p>
      <div class="flex flex-wrap items-center gap-space-3 pt-space-1">
        <!-- CTA utama: anchor ke #katalog-grid -->
        <a href="#katalog-grid" class="inline-flex items-center justify-center gap-space-2 h-12 px-space-5 rounded-md bg-gradient-to-br from-gold-500 to-gold-600 text-on-accent font-semibold transition-transform duration-button-press hover:-translate-y-0.5 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-gold-500/40">
          <span class="font-body text-body font-semibold">Lihat Katalog</span><span class="material-symbols-outlined text-lg">arrow_downward</span>
        </a>
        <!-- WhatsApp: pakai nomor asli aplikasi -->
        <a href="https://wa.me/…" class="inline-flex items-center justify-center gap-space-2 h-12 px-space-5 rounded-md border border-navy-600 bg-navy-900/60 text-on-primary font-semibold hover:border-gold-400 transition-colors">
          <span class="material-symbols-outlined text-lg text-gold-400">chat</span><span class="font-body text-body font-semibold">Hubungi via WhatsApp</span>
        </a>
      </div>
      <!-- baris kontak kecil: call / location_on / schedule, ikon text-gold-400 -->
      <div class="flex flex-wrap items-center gap-x-space-5 gap-y-space-2 pt-space-2 text-navy-300 font-small text-small">…</div>
    </div>

    <!-- Kolase foto (kolom kanan) -->
    <div class="lg:col-span-5 grid grid-cols-2 gap-space-3 items-center">
      <div class="rounded-lg overflow-hidden border border-navy-700 bg-navy-950 aspect-[4/3] shadow-lg"><img … class="w-full h-full object-cover"></div>
      <div class="rounded-lg overflow-hidden border border-navy-700 bg-navy-950 aspect-[4/3] shadow-lg"><img … class="w-full h-full object-cover"></div>
      <div class="col-span-2 rounded-lg overflow-hidden border border-navy-700 bg-navy-950 aspect-[16/9] shadow-lg"><img … class="w-full h-full object-cover"></div>
    </div>
  </div>
</section>
```
- Kolase kanan: gunakan **3 gambar produk dari data yang sudah tersedia di halaman** (mis. 3 produk pertama). Jika tidak ada data yang cocok tanpa menambah query/logic, gunakan aset gambar statis yang sudah ada di `public/`, atau **hilangkan kolom kanan** dan biarkan kolom kiri `lg:col-span-12`.
- Teks hero/nomor kontak: pakai teks & kontak yang sekarang sudah ada bila berbeda.

### 5.2 Bar Pencarian + Kategori (melayang menimpa hero)
```html
<section class="-mt-space-6 relative z-20 md:mx-space-4 bg-surface rounded-lg border border-navy-100 shadow-md p-space-4 md:p-space-5 flex flex-col gap-space-4">
  <!-- FORM PENCARIAN ASLI: pertahankan action, method, name="…", value request -->
  <form … class="flex flex-col sm:flex-row gap-space-3">
    <label class="relative flex-1 flex items-center">
      <span class="material-symbols-outlined absolute left-space-4 text-xl text-text-muted pointer-events-none">search</span>
      <input name="{{ nama field asli }}" type="search" placeholder="Cari semen, cat, besi, perkakas…" class="w-full h-12 pl-11 pr-space-4 rounded-md border border-outline bg-surface font-body text-body text-on-surface placeholder:text-text-muted focus:border-gold-500 focus:ring-4 focus:ring-gold-500/20 focus:outline-none">
    </label>
    <button type="submit" class="inline-flex items-center justify-center gap-space-2 h-12 px-space-5 rounded-md bg-gradient-to-br from-gold-500 to-gold-600 text-on-accent font-semibold hover:-translate-y-0.5 transition-transform shrink-0">
      <span class="material-symbols-outlined text-xl">search</span><span class="font-body text-body font-semibold">Cari Produk</span>
    </button>
  </form>

  <!-- Chip kategori: HANYA jika aplikasi sudah punya filter kategori -->
  <div class="flex items-center gap-space-2 overflow-x-auto pb-1" role="tablist">
    <!-- aktif -->
    <a class="inline-flex items-center gap-space-2 h-9 px-space-4 rounded-full bg-navy-900 text-on-primary font-small text-small font-semibold shrink-0"><span class="material-symbols-outlined text-base text-gold-400">apps</span>Semua</a>
    <!-- non-aktif -->
    <a class="inline-flex items-center h-9 px-space-4 rounded-full bg-navy-50 text-navy-700 hover:bg-navy-100 font-small text-small font-medium shrink-0">Semen</a>
  </div>
</section>
```
- Kolom pencarian **harus tetap** mengirim ke endpoint & nama parameter yang sama seperti sekarang.
- Chip kategori / dropdown "Urutkan": **hanya dirender bila fiturnya sudah ada** (mis. parameter `category`/`sort` sudah ditangani controller). Jangan menambah filter/sort baru. Bila belum ada → hapus.

### 5.3 Grid Produk
Header seksi: `h2` "Produk Terlaris" (atau judul yang ada) + sub-judul kecil. Grid:
`grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-space-4 md:gap-space-5 items-stretch`, `id="katalog-grid"` pada `<section>`.

Kartu produk (loop `@foreach` yang sudah ada):
```html
<article class="product-card bg-surface rounded-lg border border-navy-100 shadow-sm overflow-hidden flex flex-col h-full transition-shadow duration-card-hover ease-card-hover hover:shadow-md hover:border-outline">
  <div class="relative aspect-[4/3] bg-navy-50 overflow-hidden">
    <img src="{{ gambar produk }}" alt="{{ nama }}" class="w-full h-full object-cover transition-transform duration-card-hover ease-card-hover hover:scale-105">
    <!-- badge kategori (jika data kategori ada) -->
    <span class="absolute top-space-3 left-space-3 px-space-2 py-1 rounded-sm bg-surface/95 font-overline text-overline font-semibold text-navy-800">{{ kategori }}</span>
  </div>
  <div class="p-space-4 flex flex-col flex-1 gap-space-2">
    <!-- badge stok (lihat varian di bawah) -->
    <span class="inline-flex items-center gap-1 self-start px-space-2 py-0.5 rounded-full bg-success-bg text-on-success-bg font-overline text-overline font-semibold">
      <span class="w-1.5 h-1.5 rounded-full bg-success"></span>Stok tersedia
    </span>
    <h3 class="font-h3 text-h3 text-on-surface truncate">{{ nama }}</h3>
    <p class="font-small text-small text-text-muted">{{ satuan }}</p>
    <p class="mt-auto pt-space-2 font-h2 text-h2 text-navy-900 tabular-nums">
      <span class="font-small text-small text-gold-700 font-semibold mr-1">Rp</span>{{ harga (angka saja, tanpa "Rp") }}
    </p>
  </div>
  <footer class="px-space-4 pb-space-4">
    <!-- TOMBOL / FORM TAMBAH KERANJANG ASLI dipertahankan; hanya ganti class -->
    <button type="submit" class="w-full h-11 rounded-md bg-surface border border-outline text-navy-900 font-semibold transition-colors duration-button-press hover:bg-accent hover:border-accent hover:text-on-accent focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-gold-500/30">
      <span class="font-small text-small font-semibold">+ Keranjang</span>
    </button>
  </footer>
</article>
```
**Varian badge stok** (hanya bila data stok memang ada; gunakan kondisi yang sudah ada):
- Tersedia: `bg-success-bg text-on-success-bg` + titik `bg-success`
- Menipis: `bg-warning-bg text-on-warning-bg` + titik `bg-warning`
- Habis: `bg-surface-variant text-on-surface-variant` + titik `bg-navy-500`, gambar `grayscale opacity-75`, harga `text-text-muted`, tombol `disabled` → `bg-navy-100 border border-outline text-navy-600 cursor-not-allowed` label "Stok Habis".

Jika tidak ada data stok, **jangan mengarang badge stok**; hilangkan.
Pastikan JS lama untuk "tambah ke keranjang" tetap menemukan elemennya (pertahankan class/id/atribut `data-*` lama pada tombol/form).

### 5.4 Strip Kepercayaan (statis)
`grid grid-cols-1 md:grid-cols-3 gap-space-4 pt-space-2`, tiap kartu:
```html
<article class="bg-surface rounded-lg border border-navy-100 shadow-sm p-space-5 flex items-start gap-space-4">
  <div class="w-11 h-11 rounded-md bg-gold-100 text-gold-700 flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-2xl">inventory</span></div>
  <header class="flex flex-col gap-space-1">
    <h3 class="font-h3 text-h3 text-on-surface">Produk lengkap</h3>
    <p class="font-small text-small text-text-muted">Semen, cat, besi, atap, pipa, hingga perkakas proyek tersedia.</p>
  </header>
</article>
```
Tiga kartu: **Produk lengkap** (`inventory`), **Ambil di toko** (`storefront`, "Pesan dulu dari HP, ambil barang kapan saja tanpa antre lama."), **Bayar di toko** (`payments`, "Tanpa bayar di muka. Cek kondisi barang dulu baru bayar di kasir.").

### 5.5 Toast "Ditambahkan ke keranjang"
Tampilan toast (`fixed bottom-20 md:bottom-6 right-space-5 bg-navy-900 text-on-primary rounded-md shadow-lg border border-navy-700`) **hanya dipakai jika aplikasi sudah memiliki flash/toast notifikasi**. Pasang styling ini pada mekanisme yang sudah ada. Jangan membuat logic toast baru.

---

## 6. Halaman Keranjang (`code_fbbfea.html`)

`<main>`: `flex-1 max-w-6xl w-full mx-auto px-space-4 md:px-space-5 py-space-5 md:py-space-6 flex flex-col gap-space-6 pb-28 md:pb-space-7`

### 6.1 Header + Stepper
- `h1` "Keranjang" (`font-h1 text-h1-mobile md:text-h1`) + paragraf `text-text-muted` "Periksa kembali barang Anda sebelum checkout."
- Kanan: tombol sekunder `← Lanjut Belanja` (`h-11 px-space-4 rounded-md bg-surface border border-outline hover:border-gold-500`, ikon `arrow_back`) → link ke katalog (route yang ada).
- **Stepper statis** (`<ol>` dalam `bg-surface border border-navy-100 rounded-lg px-space-4 py-space-3`): langkah 1 "Keranjang" aktif (lingkaran `bg-accent text-on-accent`), langkah 2 "Konfirmasi", 3 "Ambil & Bayar di Toko" (lingkaran `bg-navy-100 text-navy-600`), dipisah ikon `chevron_right`. Ini murni visual dan boleh ditambahkan.

### 6.2 Keranjang Berisi (2 kolom)
`<section class="grid grid-cols-1 lg:grid-cols-12 gap-space-5 items-start">`

**Kiri** `lg:col-span-8 bg-surface rounded-lg border border-navy-100 shadow-sm divide-y divide-navy-100`, tiap item (loop asli):
```html
<article class="cart-item p-space-4 md:p-space-5 flex flex-col sm:flex-row sm:items-center gap-space-4">
  <img src="{{ gambar }}" alt="{{ nama }}" class="w-[88px] h-[88px] rounded-md object-cover bg-navy-50 shrink-0">
  <div class="flex-1 flex flex-col gap-space-1 min-w-0">
    <h3 class="font-h3 text-h3 text-on-surface truncate">{{ nama }}</h3>
    <p class="font-small text-small text-text-muted tabular-nums">{{ satuan }} · {{ harga satuan }}</p>
  </div>
  <div class="flex items-center justify-between sm:justify-end gap-space-4">
    <!-- Kontrol qty ASLI (form/tombol/JS yang ada) dibungkus gaya ini -->
    <div class="inline-flex items-center h-10 rounded-md border border-outline bg-surface">
      <button type="…" aria-label="Kurangi jumlah" class="w-10 h-full flex items-center justify-center text-navy-700 hover:bg-navy-50 rounded-l-md">−</button>
      <span class="w-10 text-center font-small text-small font-semibold tabular-nums">{{ qty }}</span>
      <button type="…" aria-label="Tambah jumlah" class="w-10 h-full flex items-center justify-center text-navy-700 hover:bg-navy-50 rounded-r-md">+</button>
    </div>
    <p class="font-h3 text-h3 font-bold text-navy-900 tabular-nums min-w-28 text-right">{{ subtotal item }}</p>
    <!-- Hapus ASLI -->
    <button type="…" aria-label="Hapus item" class="w-10 h-10 rounded-md text-danger hover:bg-danger-bg flex items-center justify-center transition-colors">
      <span class="material-symbols-outlined text-xl">delete</span>
    </button>
  </div>
</article>
```
> Jika qty sebelumnya berupa `<input type="number">` atau form, **pertahankan elemen/atribut aslinya** dan stylekan agar terlihat sepadan (tinggi 40px, border `outline`, radius `md`). Jangan mengganti dengan tombol palsu yang tidak terhubung ke logic.

**Kanan** — Ringkasan Pesanan (`<aside class="lg:col-span-4 lg:sticky lg:top-24 bg-surface rounded-lg border border-navy-100 shadow-sm p-space-5 flex flex-col gap-space-4">`):
1. `h2` "Ringkasan Pesanan"
2. Baris `Subtotal (n item)` ←→ nominal (`font-semibold tabular-nums`)
3. Catatan: `font-small text-small text-text-muted bg-navy-50 rounded-sm p-space-3` — "Pembayaran dilakukan langsung di kasir toko saat pengambilan barang."
4. Garis `border-t border-navy-100`, baris **Total** (`font-h2 text-h2 font-extrabold text-navy-900 tabular-nums`)
5. Textarea catatan (`rounded-md border border-outline px-space-3 py-space-2 focus:border-gold-500 focus:ring-4 focus:ring-gold-500/20`) — **hanya jika field catatan sudah ada** di form checkout; pertahankan `name` aslinya.
6. Tombol **Buat Pesanan** (primary, `w-full py-space-3`) — pertahankan form/route checkout asli.
7. Baris kecil dengan ikon `verified_user` (`text-success`): "Tidak ada pembayaran online."

Mobile: ringkasan tampil di bawah daftar item (boleh dibuat bar bawah tetap hanya jika tidak membutuhkan JS baru).

### 6.3 Keranjang Kosong
```html
<section class="bg-surface rounded-lg border border-navy-100 shadow-sm py-space-7 px-space-5 text-center flex flex-col items-center gap-space-4">
  <div class="w-24 h-24 rounded-full bg-gold-100 text-gold-700 flex items-center justify-center mx-auto"><span class="material-symbols-outlined text-5xl">shopping_cart</span></div>
  <h2 class="font-h2 text-h2 text-on-surface">Keranjang masih kosong.</h2>
  <p class="font-body text-body text-text-muted max-w-md mx-auto">Pilih material bangunan dari katalog untuk mulai membuat pesanan pengambilan di toko.</p>
  <a href="{{ route katalog }}" class="inline-flex items-center justify-center h-12 px-space-5 rounded-md bg-gradient-to-br from-gold-500 to-gold-600 text-on-accent font-semibold"><span class="font-body text-body font-semibold">Lihat Katalog</span></a>
</section>
```
Gunakan kondisi `@if/@empty` yang sudah ada untuk memilih tampilan berisi vs kosong.

### 6.4 "Produk yang sering dibeli"
Grid `grid-cols-2 md:grid-cols-4` kartu produk ringkas (gambar 4:3, nama, satuan, harga).
**Hanya tampilkan bila data produk rekomendasi sudah tersedia di view tanpa perlu query/logic baru.** Jika tidak, hapus seksi ini (jangan mengubah controller).

---

## 7. Halaman Pesanan Saya (`code_1.html`)

`<main>`: `flex-1 max-w-6xl w-full mx-auto px-space-4 md:px-space-5 py-space-5 md:py-space-6 flex flex-col gap-space-5 pb-24 md:pb-space-7`

### 7.1 Header
```html
<section class="flex flex-col md:flex-row md:items-end justify-between gap-space-4">
  <div>
    <p class="font-overline text-overline uppercase text-gold-700 mb-space-1">RIWAYAT BELANJA</p>
    <h1 class="font-h1 text-h1-mobile md:text-h1 text-on-surface">Pesanan Saya</h1>
  </div>
  <!-- Kolom cari pesanan: HANYA jika pencarian pesanan sudah ada -->
</section>
```

### 7.2 Tab filter status (pill)
Aktif: `h-10 px-space-4 rounded-full bg-navy-900 text-on-primary font-small text-small font-semibold`
Non-aktif: `h-10 px-space-4 rounded-full bg-surface border border-outline text-navy-600 hover:border-navy-300 font-small text-small font-medium`
**Hanya render bila filter status pesanan sudah ada.** Bila belum, hapus bagian ini (jangan menambah filter).

### 7.3 Kartu Pesanan
Ubah daftar lama menjadi **kartu terpisah** (`flex flex-col gap-space-4`), satu kartu per pesanan (loop asli):
```html
<article class="order-card bg-surface rounded-lg border border-navy-100 shadow-sm p-space-5 transition-shadow duration-card-hover ease-card-hover hover:shadow-md hover:border-outline cursor-pointer">
  <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-space-4">
    <div class="flex items-start gap-space-4">
      <img src="{{ gambar item pertama }}" alt="" class="w-16 h-16 rounded-md object-cover bg-navy-50 shrink-0">
      <div class="flex flex-col gap-space-1">
        <h3 class="font-h3 text-h3 text-on-surface">{{ nama produk pertama }}</h3>
        <p class="font-small text-small text-text-muted">+{{ n }} produk lainnya</p> <!-- hanya jika >1 item -->
        <div class="flex flex-wrap items-center gap-x-space-3 gap-y-1">
          <span class="font-small text-small text-text-muted tabular-nums">{{ kode pesanan }} · {{ tanggal }}</span>
          <!-- Jika sebelumnya ada "Notifikasi baru": -->
          <span class="inline-flex items-center gap-1.5 font-small text-small font-semibold text-gold-700">
            <span class="w-2 h-2 rounded-full bg-accent animate-pulse"></span><span>Pembaruan baru</span>
          </span>
        </div>
      </div>
    </div>
    <!-- Badge status: pilih varian dari status asli -->
    <span role="status" class="inline-flex items-center gap-space-2 h-7 px-space-3 rounded-full bg-success-bg text-on-success-bg self-start shrink-0">
      <span class="w-1.5 h-1.5 rounded-full bg-success"></span><span class="font-small text-small font-semibold">Siap Diambil &amp; Dibayar</span>
    </span>
  </div>
  <div class="mt-space-4 pt-space-4 border-t border-navy-100 flex items-center justify-between">
    <div class="flex items-baseline gap-space-3">
      <span class="font-small text-small text-text-muted">Total belanja</span>
      <span class="font-h2 text-h2 font-bold text-navy-900 tabular-nums">{{ total }}</span>
    </div>
    <span class="inline-flex items-center gap-1 font-small text-small font-semibold text-navy-700">Lihat detail <span class="material-symbols-outlined text-base">arrow_forward</span></span>
  </div>
</article>
```
- Jadikan **kartu seluruhnya tautan** ke halaman detail pesanan **hanya jika route detail sudah ada** (bungkus dengan `<a>` / pakai route yang ada). Jika detail belum ada, hilangkan teks "Lihat detail", panah, dan `cursor-pointer`.
- Jangan menambah thumbnail jika data gambar item pesanan tidak tersedia tanpa query baru; boleh dihilangkan atau pakai ikon `inventory_2` di kotak `bg-navy-50`.
- Pemetaan **status asli → badge** (sesuaikan dengan nilai status yang sudah ada di aplikasi; jangan mengubah nilai status):

| Status | Kelas badge | Titik |
|---|---|---|
| Diproses / Menunggu | `bg-warning-bg text-on-warning-bg` | `bg-warning` |
| Siap Diambil & Dibayar | `bg-success-bg text-on-success-bg` | `bg-success` |
| Selesai | `bg-surface-variant text-on-surface-variant` | `bg-navy-600` |
| Dibatalkan | `bg-danger-bg text-on-danger-bg` | `bg-danger` |

- Format tanggal: gunakan format yang sudah ada (mockup: `09 Des 2026, 04:57`).
- Label notifikasi lama "Notifikasi baru" → ganti teks tampilan menjadi **"Pembaruan baru"** dengan titik emas berdenyut, **tanpa mengubah kondisi** yang menentukan kemunculannya.

### 7.4 State kosong
Jika `@empty`: kartu putih terpusat, ikon `inventory_2` dalam lingkaran `bg-gold-100`, teks "Belum ada pesanan", tombol primary "Mulai Belanja" → katalog.

---

## 8. Halaman Masuk (`code.html`)

Layout: `<main class="flex-1 max-w-6xl w-full mx-auto px-space-4 md:px-space-5 py-space-6 md:py-space-7 flex items-center justify-center">` berisi kartu split:

`<section class="w-full max-w-4xl bg-surface rounded-xl border border-navy-100 shadow-lg overflow-hidden grid grid-cols-1 lg:grid-cols-12">`

- **Panel kiri (brand)** `lg:col-span-5 relative overflow-hidden bg-gradient-to-br from-navy-900 to-navy-800 p-space-6 md:p-space-7 text-on-primary flex flex-col justify-between gap-space-6`: lingkaran dekoratif emas, pill "Toko bahan bangunan", `h1` "Belanja proyek lebih **cepat & rapi.**" (kata terakhir `text-gold-400`), paragraf pendek, dan 3 poin dengan ikon (`storefront`, `notifications_active`, `payments`) di kotak `w-8 h-8 rounded-sm bg-gold-500/15 text-gold-400`.
- **Panel kanan (form)** `lg:col-span-7 p-space-6 md:p-space-7 flex flex-col justify-center gap-space-5`: overline "AKUN PELANGGAN", `h2` "Masuk", teks bantu, lalu form.

Form — **pertahankan `action`, `method`, `@csrf`, `name`, `old()`, `@error`, dan route lupa password/daftar aslinya**:
- Input email (ikon `mail`) & password (ikon `lock`, `pr-12`) dengan gaya input standar.
- Tombol mata tampil/sembunyikan password: ini JS kecil murni UI di mockup (toggle `type` password↔text, ikon `visibility`↔`visibility_off`). Boleh disertakan **karena tidak menyentuh logic autentikasi**.
- Checkbox "Ingat saya" (`name` asli bila ada) dan tautan "Lupa password?" **hanya jika fitur/route-nya sudah ada**.
- Tombol submit primary full-width "Masuk →" (`type="submit"`; **hapus** `onclick="window.location…"` dan `onsubmit="return false"` dari mockup, itu hanya navigasi tiruan).
- Tautan "Belum punya akun? Daftar pelanggan" **hanya jika route registrasi ada**.
- Tampilkan pesan error validasi dengan gaya `text-danger font-small text-small` di bawah field, memakai `@error` yang sudah ada.

---

## 9. Elemen Mockup yang Butuh Logic Baru (Keputusan)

| Elemen di mockup | Keputusan |
|---|---|
| Chip kategori & dropdown "Urutkan" (Katalog) | Render hanya jika filter/sort sudah didukung backend; jika tidak, hapus |
| Badge stok (tersedia/menipis/habis) | Render hanya jika data stok sudah dikirim ke view |
| Badge jumlah keranjang di navbar | Render hanya jika jumlah sudah tersedia di view/composer |
| Toast "Ditambahkan ke keranjang" | Pakai styling pada flash/toast yang sudah ada; jangan buat baru |
| Tab filter status & kolom cari (Pesanan) | Render hanya jika sudah ada fiturnya |
| Tautan/Lihat detail pesanan | Hanya jika route detail sudah ada |
| Seksi "Produk yang sering dibeli" | Hanya jika datanya sudah ada di view |
| Textarea "Catatan untuk toko" | Hanya jika field catatan sudah ada di checkout |
| Stepper (Keranjang → Konfirmasi → Ambil & Bayar) | Boleh (statis, visual saja) |
| Kolase foto hero | Pakai gambar produk/aset yang ada; atau hapus kolom |
| Toggle tampilkan password (Login) | Boleh (JS UI kecil, tidak menyentuh auth) |
| Tombol "Daftar", "Lupa password", "Ingat saya" | Hanya jika route/fitur sudah ada |
| Data contoh (produk, harga, ID pesanan, angka) | **Jangan disalin**; pakai data asli |
| Link `../katalog/Katalog.html` dll. | Ganti dengan `route()` asli |
| Atribut `data-component-*`, `data-design-text-token`, `data-stitch-vh` | **Hapus**, hanya metadata alat desain |

---

## 10. Aksesibilitas & Kualitas

- Semua tombol ikon punya `aria-label`; gambar punya `alt` (nama produk).
- Fokus terlihat: `focus-visible:ring-4 focus-visible:ring-gold-500/40` (atau `/30`).
- Status tidak hanya warna: sertakan titik + teks.
- Teks di atas emas **selalu navy** (`text-on-accent`), bukan putih.
- Area sentuh ≥ 44px pada mobile (tombol `h-11`/`h-12`).
- Hormati `prefers-reduced-motion` (CSS di §2.2).
- Uji di lebar 360px, 768px, 1280px; tidak boleh ada scroll horizontal pada body.

---

## 11. Checklist Penyelesaian

**Setup**
- [ ] Token Tailwind (§2.1) terpasang, plugin forms/container-queries ada
- [ ] Font Inter + Plus Jakarta Sans + Material Symbols termuat
- [ ] Layout utama: navbar, footer, tab bar mobile sesuai §4

**Halaman**
- [ ] Katalog: hero, pencarian melayang, grid produk, strip kepercayaan
- [ ] Keranjang: header + stepper, item, ringkasan sticky, kondisi kosong
- [ ] Pesanan: header, kartu pesanan, badge status, state kosong
- [ ] Login: kartu split brand + form

**Keamanan perubahan (WAJIB)**
- [ ] `git diff --stat` tidak menunjukkan perubahan di `app/`, `routes/`, `database/`
- [ ] Semua `route()`, `@csrf`, `name`, `id`, `data-*`, `wire:*`/`x-*` yang dipakai logic tetap ada
- [ ] Tidak ada data contoh dari mockup yang tersisa
- [ ] Alur uji manual lolos: login → cari → tambah keranjang → ubah qty → hapus → buat pesanan → lihat pesanan → logout
- [ ] Tidak ada error di console browser dan log Laravel

**Laporan akhir ke saya:** daftar file yang diubah, elemen mockup yang **sengaja dihilangkan** karena butuh logic baru (sesuai §9), dan hal apa pun yang meragukan.
