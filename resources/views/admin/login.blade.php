<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login Admin | Usaha Bersama 2</title>
<script>
  (function(){
    var t = localStorage.getItem('theme');
    if(!t){ t = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'; }
    document.documentElement.setAttribute('data-theme', t);
  })();
</script>
<style>
:root{
  --bg:#F5F6F8; --surface:#FFFFFF; --border:#D0D5DD; --text:#101828;
  --muted:#667085; --primary:#C9A227; --primary-hover:#B08D1E; --on-primary:#0F1B2D;
  --aside-1:#0F1B2D; --aside-2:#29466b; --error-bg:#FEE4E2; --error-text:#B42318;
}
[data-theme="dark"]{
  --bg:#0B1220; --surface:#131E33; --border:#22304A; --text:#F2F4F7;
  --muted:#98A2B3; --primary:#E0B93A; --primary-hover:#F0CA55; --on-primary:#0B1220;
  --aside-1:#080E1A; --aside-2:#1B2F4D; --error-bg:#3A1714; --error-text:#F97066;
}
*{box-sizing:border-box}
body{
  margin:0; min-height:100vh; display:grid; place-items:center; padding:20px;
  background:var(--bg); color:var(--text);
  font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;
}
.login{
  display:grid; grid-template-columns:1fr 1fr; width:100%; max-width:880px;
  background:var(--surface); border-radius:18px; overflow:hidden;
  box-shadow:0 20px 50px rgba(0,0,0,.18);
}
.login-aside{
  padding:48px; color:#fff; display:flex; flex-direction:column; justify-content:center; gap:14px;
  background:linear-gradient(145deg,var(--aside-1),var(--aside-2));
}
.logo{
  display:grid; place-items:center; width:52px; height:52px; border-radius:12px;
  background:#C9A227; color:#0F1B2D; font-weight:800; font-size:18px;
}
.login-aside h1{margin:8px 0 0; font-size:26px}
.login-aside p{margin:0; color:rgba(255,255,255,.75); line-height:1.6}
.login-form{padding:48px; position:relative}
.theme-btn{
  position:absolute; top:16px; right:16px; width:36px; height:36px; border-radius:10px;
  border:1px solid var(--border); background:transparent; color:var(--text); cursor:pointer; font-size:16px;
}
.login-form h2{margin:0 0 4px; font-size:24px}
.sub{margin:0 0 24px; color:var(--muted); font-size:14px}
form{display:grid; gap:16px}
label{display:grid; gap:6px; font-size:14px; font-weight:600}
input{
  width:100%; padding:12px 14px; border:1px solid var(--border); border-radius:10px;
  font:inherit; background:var(--surface); color:var(--text);
}
input:focus{outline:none; border-color:var(--primary); box-shadow:0 0 0 3px rgba(201,162,39,.25)}
.pw{display:flex; gap:8px}
.pw input{flex:1; min-width:0}
.btn{
  padding:12px 16px; border:0; border-radius:10px; font:inherit; font-weight:700;
  background:var(--primary); color:var(--on-primary); cursor:pointer; transition:.15s;
}
.btn:hover{background:var(--primary-hover)}
.btn.secondary{
  background:transparent; color:var(--text); border:1px solid var(--border);
  font-weight:600; white-space:nowrap;
}
.error{
  background:var(--error-bg); color:var(--error-text);
  padding:10px 12px; border-radius:8px; margin:0 0 16px; font-size:14px;
}
@media(max-width:680px){
  .login{grid-template-columns:1fr}
  .login-aside{padding:28px}
  .login-form{padding:28px}
}
</style>
</head>
<body>
<main class="login">
  <section class="login-aside">
    <div class="logo">UB</div>
    <h1>Usaha Bersama 2</h1>
    <p>Kelola katalog dan informasi toko dari satu panel yang aman.</p>
  </section>

  <section class="login-form">
    <button type="button" class="theme-btn" id="themeBtn" aria-label="Ganti tema">🌓</button>
    <h2>Masuk Admin</h2>
    <p class="sub">Gunakan akun administrator.</p>

    @if(session('error'))
      <p class="error">{{ session('error') }}</p>
    @endif
    @if($errors->any())
      <p class="error">{{ $errors->first() }}</p>
    @endif

    <form method="post" action="{{ route('admin.login.process') }}">
      @csrf
      <label>Email
        <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@email.com" required autofocus>
      </label>

      <label>Password
        <div class="pw">
          <input id="password" type="password" name="password" placeholder="••••••••" required>
          <button type="button" class="btn secondary" id="togglePw">Lihat</button>
        </div>
      </label>

      <button type="submit" class="btn">Masuk ke Dashboard</button>
    </form>
  </section>
</main>

<script>
  var pw = document.getElementById('password');
  var tg = document.getElementById('togglePw');
  tg.addEventListener('click', function(){
    var show = pw.type === 'password';
    pw.type = show ? 'text' : 'password';
    tg.textContent = show ? 'Sembunyi' : 'Lihat';
  });
  document.getElementById('themeBtn').addEventListener('click', function(){
    var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    localStorage.setItem('theme', next);
  });
</script>
</body>
</html>