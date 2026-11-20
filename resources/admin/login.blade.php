
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Usaha Bersama 2</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f3f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .container {
            width: 100%;
            max-width: 1050px;
            min-height: 610px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(15, 23, 42, .12);
        }

        .left {
            background: linear-gradient(145deg, #111d35, #243d61);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .left::after {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border: 65px solid rgba(255,255,255,.05);
            border-radius: 50%;
            right: -150px;
            bottom: -100px;
        }

        .brand {
            font-size: 19px;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }

        .brand span {
            color: #ff9f43;
        }

        .hero {
            position: relative;
            z-index: 1;
        }

        .hero .tag {
            display: inline-block;
            background: rgba(255,159,67,.15);
            color: #ffad62;
            padding: 8px 15px;
            border-radius: 30px;
            font-size: 12px;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: 37px;
            line-height: 1.4;
            margin-bottom: 18px;
        }

        .hero h1 span {
            color: #ff9f43;
        }

        .hero p {
            color: #cbd5e1;
            font-size: 14px;
            line-height: 1.9;
            max-width: 380px;
        }

        .features {
            position: relative;
            z-index: 1;
            margin-top: 35px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
            color: #e2e8f0;
            font-size: 13px;
        }

        .check {
            width: 27px;
            height: 27px;
            background: rgba(255,159,67,.2);
            color: #ffad62;
            display: grid;
            place-items: center;
            border-radius: 50%;
        }

        .copyright {
            color: #94a3b8;
            font-size: 11px;
            position: relative;
            z-index: 1;
        }

        .right {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right h2 {
            color: #17243b;
            font-size: 29px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #8993a5;
            font-size: 13px;
            margin-bottom: 35px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            color: #344054;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .input-wrap {
            position: relative;
        }

        input {
            width: 100%;
            height: 51px;
            border: 1px solid #e0e5ed;
            border-radius: 10px;
            padding: 0 15px;
            outline: none;
            font-size: 13px;
            color: #17243b;
            transition: .3s;
        }

        input:focus {
            border-color: #f39a3d;
            box-shadow: 0 0 0 3px rgba(243,154,61,.12);
        }

        .password-input {
            padding-right: 65px;
        }

        .toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #64748b;
            cursor: pointer;
            font-size: 11px;
        }

        .btn {
            width: 100%;
            height: 52px;
            background: #f39a3d;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .3s;
            margin-top: 10px;
        }

        .btn:hover {
            background: #e78320;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(243,154,61,.25);
        }

        .error {
            padding: 12px 15px;
            background: #fff1f0;
            color: #d92d20;
            border-radius: 9px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .security {
            text-align: center;
            color: #98a2b3;
            font-size: 11px;
            margin-top: 25px;
        }

        @media(max-width: 750px) {
            .container {
                grid-template-columns: 1fr;
            }

            .left {
                padding: 35px 30px;
                min-height: 300px;
            }

            .hero h1 {
                font-size: 27px;
            }

            .features {
                display: none;
            }

            .copyright {
                margin-top: 30px;
            }

            .right {
                padding: 40px 28px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="left">

        <div class="brand">
            USAHA <span>BERSAMA 2</span>
        </div>

        <div class="hero">
            <div class="tag">ADMINISTRATOR PANEL</div>

            <h1>
                Selamat Datang di
                <span>Panel Admin</span>
            </h1>

            <p>
                Kelola informasi toko, katalog produk, kategori
                bahan bangunan, dan informasi lainnya melalui
                satu halaman administrasi.
            </p>

            <div class="features">
                <div class="feature">
                    <div class="check">✓</div>
                    Manajemen katalog produk
                </div>

                <div class="feature">
                    <div class="check">✓</div>
                    Pengelolaan informasi toko
                </div>

                <div class="feature">
                    <div class="check">✓</div>
                    Pengaturan konten website
                </div>
            </div>
        </div>

        <div class="copyright">
            © 2026 Toko Bangunan Usaha Bersama 2
        </div>

    </div>

    <div class="right">

        <h2>Login Admin</h2>

        <p class="subtitle">
            Silakan masuk menggunakan akun administrator.
        </p>

        @if(session('error'))
            <div class="error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.process') }}" method="POST">

            @csrf

            <div class="form-group">
                <label>Email Administrator</label>

                <input
                    type="email"
                    name="email"
                    placeholder="Masukkan email admin"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="form-group">
                <label>Password</label>

                <div class="input-wrap">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="password-input"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle"
                        onclick="togglePassword()"
                    >
                        LIHAT
                    </button>
                </div>
            </div>

            <button type="submit" class="btn">
                Masuk ke Dashboard →
            </button>

        </form>

        <div class="security">
            🔒 Halaman khusus administrator toko
        </div>

    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const button = document.querySelector('.toggle');

        if (password.type === 'password') {
            password.type = 'text';
            button.textContent = 'SEMBUNYIKAN';
        } else {
            password.type = 'password';
            button.textContent = 'LIHAT';
        }
    }
</script>

</body>
</html>
