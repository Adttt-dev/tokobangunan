
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
        }
        header {
            background: #172554;
            color: white;
            padding: 22px 35px;
        }
        main {
            max-width: 1000px;
            margin: 40px auto;
            padding: 25px;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 15px #0001;
        }
        a, button {
            display: inline-block;
            padding: 12px 20px;
            border: 0;
            border-radius: 7px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }
        button { background: #dc2626; }
    </style>
</head>
<body>
    <header>
        <h2>Admin Toko Bangunan Usaha Bersama 2</h2>
    </header>

    <main>
        <div class="card">
            <h2>Selamat Datang, Admin!</h2>
            <p>Dashboard pengelolaan website toko bangunan.</p>

            <h3>Menu Pengelolaan</h3>
            <a href="#">Kelola Produk</a>

            <form action="/admin/logout" method="POST" style="margin-top:25px">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </div>
    </main>
</body>
</html>
