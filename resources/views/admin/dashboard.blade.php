@extends('layouts.admin')
@section('page-title','Dashboard')

@section('content')
<style>
  .hero{
    padding:28px 32px; border-radius:16px; color:#fff; margin-bottom:24px;
    background:linear-gradient(135deg,#0F1B2D,#29466b);
    display:grid; gap:6px;
  }
  .hero p{margin:0; font-size:13px; letter-spacing:.08em; text-transform:uppercase; color:#E0B93A; font-weight:600}
  .hero h2{margin:0; font-size:26px}
  .hero span{color:rgba(255,255,255,.75); font-size:14px}

  .stats{display:grid; grid-template-columns:repeat(3,1fr); gap:20px; margin-bottom:24px}
  .stats article{
    display:grid; gap:4px; padding:22px 24px; border-radius:14px;
    background:var(--surface,#fff); border:1px solid var(--border,#E4E7EC);
    box-shadow:0 1px 3px rgba(16,24,40,.06); border-left:4px solid var(--primary,#C9A227);
  }
  .stats article b{font-size:34px; line-height:1.1; color:var(--text,#101828)}
  .stats article span{font-size:14px; color:var(--muted,#667085)}

  .panel{
    padding:24px 28px; border-radius:14px;
    background:var(--surface,#fff); border:1px solid var(--border,#E4E7EC);
    box-shadow:0 1px 3px rgba(16,24,40,.06);
  }
  .panel h2{margin:0 0 16px; font-size:18px; color:var(--text,#101828)}
  .quick{display:grid; grid-template-columns:repeat(3,1fr); gap:14px}
  .quick a{
    display:block; text-align:center; padding:14px 16px; border-radius:10px;
    border:1px solid var(--border,#E4E7EC); color:var(--text,#101828);
    font-weight:600; text-decoration:none; transition:.15s;
  }
  .quick a:hover{
    background:var(--primary,#C9A227); border-color:var(--primary,#C9A227);
    color:var(--on-primary,#0F1B2D);
  }

  @media(max-width:860px){
    .stats,.quick{grid-template-columns:1fr}
    .hero{padding:22px}
  }
</style>

<section class="hero">
  <p>Selamat datang</p>
  <h2>Kelola toko dalam satu tempat.</h2>
  <span>Perbarui katalog, profil, galeri, dan informasi kontak.</span>
</section>

<div class="stats">
  <article>
    <b>{{ $productCount }}</b>
    <span>Total Produk</span>
  </article>
  <article>
    <b>{{ $categoryCount }}</b>
    <span>Total Kategori</span>
  </article>
  <article>
    <b>{{ $galleryCount }}</b>
    <span>Foto Galeri</span>
  </article>
</div>

<section class="panel">
  <h2>Akses Cepat</h2>
  <div class="quick">
    <a href="{{ route('admin.products.create') }}">Tambah Produk</a>
    <a href="{{ route('admin.categories.create') }}">Tambah Kategori</a>
    <a href="{{ route('admin.gallery.index') }}">Kelola Galeri</a>
  </div>
</section>
@endsection