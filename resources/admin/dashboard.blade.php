
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Admin - Usaha Bersama 2</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{background:#f4f6fa;color:#263247}
.layout{display:flex;min-height:100vh}
.sidebar{width:255px;background:#17243b;color:white;padding:28px 18px;flex-shrink:0}
.brand{font-size:18px;font-weight:bold;padding:5px 12px 35px}
.brand span{color:#ff9f43}
.menu-title{font-size:11px;color:#94a3b8;margin:20px 12px 12px}
.menu a{display:block;text-decoration:none;color:#cbd5e1;padding:13px 14px;border-radius:9px;margin-bottom:7px;font-size:14px}
.menu a:hover,.menu a.active{background:#f39a3d;color:white}
.main{flex:1;min-width:0}
.topbar{background:white;padding:22px 30px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #eee}
.topbar h2{font-size:19px}
.admin{font-size:13px;color:#64748b}
.content{padding:30px}
.welcome{background:linear-gradient(110deg,#243d61,#17243b);padding:30px;border-radius:14px;color:white;margin-bottom:25px}
.welcome h1{font-size:25px;margin-bottom:10px}
.welcome p{color:#cbd5e1;font-size:14px;line-height:1.7}
.stats{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-bottom:25px}
.card{background:white;padding:23px;border-radius:13px;box-shadow:0 3px 15px #17243b08}
.card small{color:#8792a3;font-size:13px}
.number{font-size:29px;font-weight:bold;margin-top:12px;color:#17243b}
.card-icon{font-size:23px;margin-bottom:15px}
.section{background:white;padding:25px;border-radius:13px;margin-bottom:20px}
.section h3{font-size:17px;margin-bottom:18px}
.actions{display:grid;grid-template-columns:repeat(2,1fr);gap:14px}
.action{border:1px solid #e8ebf0;border-radius:10px;padding:18px;text-decoration:none;color:#263247;transition:.2s}
.action:hover{border-color:#f39a3d;background:#fffaf4}
.action strong{display:block;margin-bottom:7px}
.action small{color:#8792a3;line-height:1.5}
.logout button{background:#e85b50;color:white;border:0;padding:10px 15px;border-radius:8px;cursor:pointer}
@media(max-width:800px){.sidebar{width:190px}.stats{grid-template-columns:1fr}.content{padding:18px}}
@media(max-width:550px){
    .layout{display:block}
    .sidebar{width:100%}
    .menu{display:grid;grid-template-columns:1fr 1fr}
    .content{padding:14px}
    .actions{grid-template-columns:1fr}
    .topbar{padding:18px}
}
</style>
</head>
<body>
<div class="layout">

<aside class="sidebar">
    <div class="brand">USAHA <span>BERSAMA 2</span></div>
    <div class="menu-title">MENU UTAMA</div>
    <nav class="menu">
        <a href="{{ route('admin.dashboard') }}" class="active">▦ Dashboard</a>
        <a href="#produk">▣ Produk</a>
        <a href="#kategori">▤ Kategori</a>
        <a href="#profil">🏪 Profil Toko</a>
        <a href="#galeri">▧ Galeri</a>
        <a href="#kontak">☎ Kontak</a>
    </nav>
    <div class="menu-title">AKUN</div>
    <form class="logout" action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit">↪ Keluar</button>
    </form>
</aside>

<main class="main">
    <header class="topbar">
        <h2>Dashboard Admin</h2>
        <div class="admin">Administrator | Usaha Bersama 2</div>
    </header>

    <div class="content">
        <section class="welcome">
            <h1>Selamat Datang, Admin! 👋</h1>
            <p>
                Selamat datang di halaman pengelolaan website
                Toko Bangunan Usaha Bersama 2.
                Kelola informasi dan katalog produk toko melalui dashboard ini.
            </p>
        </section>

        <div class="stats">
            <div class="card">
                <div class="card-icon">📦</div>
                <small>Total Produk</small>
                <div class="number">0</div>
            </div>
            <div class="card">
                <div class="card-icon">📂</div>
                <small>Total Kategori</small>
                <div class="number">0</div>
            </div>
            <div class="card">
                <div class="card-icon">🖼️</div>
                <small>Total Galeri</small>
                <div class="number">0</div>
            </div>
        </div>

        <section class="section">
            <h3>Pengelolaan Website</h3>
            <div class="actions">
                <a href="#produk" class="action" id="produk">
                    <strong>📦 Kelola Produk</strong>
                    <small>Tambah, edit, dan hapus informasi produk bahan bangunan.</small>
                </a>
                <a href="#kategori" class="action" id="kategori">
                    <strong>📂 Kelola Kategori</strong>
                    <small>Atur kategori produk bahan bangunan.</small>
                </a>
                <a href="#profil" class="action" id="profil">
                    <strong>🏪 Profil Toko</strong>
                    <small>Perbarui profil dan deskripsi toko.</small>
                </a>
                <a href="#galeri" class="action" id="galeri">
                    <strong>🖼️ Galeri Foto</strong>
                    <small>Kelola foto toko dan foto produk.</small>
                </a>
                <a href="#kontak" class="action" id="kontak">
                    <strong>☎ Informasi Kontak</strong>
                    <small>Atur alamat, nomor WhatsApp, dan informasi toko.</small>
                </a>
            </div>
        </section>

    </div>
</main>
</div>
</body>
</html>
