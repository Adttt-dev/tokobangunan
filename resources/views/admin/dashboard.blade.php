
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Usaha Bersama 2</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fa;
            color: #26364d;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #14243d;
            color: white;
            padding: 25px 18px;
        }

        .brand {
            font-size: 19px;
            font-weight: bold;
            padding: 5px 10px 30px;
            line-height: 1.5;
        }

        .brand span {
            color: #f28c28;
        }

        .menu-title {
            color: #8fa1b9;
            font-size: 11px;
            margin: 15px 10px;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
            padding: 13px 14px;
            color: #d5deeb;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 7px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #f28c28;
            color: white;
        }

        .logout {
            position: absolute;
            bottom: 25px;
            left: 18px;
            right: 18px;
        }

        .logout button {
            width: 100%;
            padding: 12px;
            background: #263b59;
            border: none;
            color: white;
            border-radius: 8px;
            cursor: pointer;
        }

        .logout button:hover {
            background: #c0392b;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 25px;
            color: #172943;
        }

        .topbar p {
            color: #7b8798;
            font-size: 13px;
            margin-top: 6px;
        }

        .admin-label {
            background: white;
            padding: 12px 17px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
            font-size: 13px;
        }

        .welcome {
            background: linear-gradient(110deg, #172943, #294d76);
            padding: 28px;
            color: white;
            border-radius: 14px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            margin-bottom: 10px;
            font-size: 22px;
        }

        .welcome p {
            color: #d5e1ef;
            font-size: 14px;
            line-height: 1.6;
        }

        .section-title {
            margin-bottom: 17px;
            font-size: 18px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .stat-card .number {
            font-size: 28px;
            font-weight: bold;
            color: #172943;
            margin: 12px 0 5px;
        }

        .stat-card p {
            font-size: 13px;
            color: #7b8798;
        }

        .stat-icon {
            font-size: 24px;
        }

        .content-card {
            background: white;
            padding: 23px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .content-card p {
            color: #6d7a8c;
            line-height: 1.7;
            font-size: 14px;
        }

        .quick-links {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 20px;
        }

        .quick-links a {
            padding: 18px;
            border: 1px solid #e7ebf0;
            border-radius: 10px;
            color: #26364d;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .quick-links a:hover {
            border-color: #f28c28;
            color: #e47c19;
        }

        @media(max-width: 850px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                padding: 20px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .quick-links {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 600px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .logout {
                position: static;
                margin-top: 20px;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            USAHA BERSAMA <span>2</span>
        </div>

        <div class="menu-title">Menu Utama</div>

        <nav class="menu">
            <a href="{{ route('admin.dashboard') }}" class="active">
                🏠 Dashboard
            </a>

            <a href="#produk">📦 Produk</a>
            <a href="#kategori">📁 Kategori Produk</a>
            <a href="#profil">🏪 Profil Toko</a>
            <a href="#galeri">🖼️ Galeri</a>
            <a href="#kontak">📞 Informasi Kontak</a>
        </nav>

        <div class="logout">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit">↪ Keluar dari Admin</button>
            </form>
        </div>

    </aside>

    <main class="main">

        <header class="topbar">
            <div>
                <h1>Dashboard Admin</h1>
                <p>Kelola informasi website Toko Bangunan Usaha Bersama 2.</p>
            </div>

            <div class="admin-label">
                👤 Administrator
            </div>
        </header>

        <section class="welcome">
            <h2>Selamat Datang di Admin Panel!</h2>
            <p>
                Melalui halaman ini, pengelola dapat mengatur informasi
                profil toko, katalog produk, kategori, galeri, dan informasi
                kontak yang ditampilkan pada website.
            </p>
        </section>

        <h3 class="section-title">Ringkasan Website</h3>

        <section class="stats">

            <div class="stat-card">
                <div class="stat-icon">📦</div>
                <div class="number">0</div>
                <p>Total Produk</p>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📁</div>
                <div class="number">0</div>
                <p>Total Kategori</p>
            </div>

            <div class="stat-card">
                <div class="stat-icon">🖼️</div>
                <div class="number">0</div>
                <p>Total Foto Galeri</p>
            </div>

        </section>

        <section class="content-card">
            <h3 class="section-title">Pengelolaan Website</h3>

            <p>
                Pilih bagian yang ingin dikelola untuk memperbarui informasi
                website Toko Bangunan Usaha Bersama 2.
            </p>

            <div class="quick-links">
                <a href="#produk">📦 Kelola Produk</a>
                <a href="#kategori">📁 Kelola Kategori</a>
                <a href="#profil">🏪 Edit Profil Toko</a>
                <a href="#galeri">🖼️ Kelola Galeri</a>
                <a href="#kontak">📞 Edit Informasi Kontak</a>
                <a href="{{ route('admin.logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    ↪ Keluar
                </a>
            </div>

            <form id="logout-form"
                  action="{{ route('admin.logout') }}"
                  method="POST"
                  style="display:none;">
                @csrf
            </form>
        </section>

    </main>

</body>
</html>
