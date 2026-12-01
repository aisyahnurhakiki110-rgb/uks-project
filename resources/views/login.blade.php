<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Sistem Manajemen UKS</title>
<style>
  *{box-sizing:border-box}
  body{margin:0;font-family:system-ui,Segoe UI,Arial,sans-serif;background:#0f0f12;color:#fff;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
  .box{background:#18181c;border:1px solid #2a2a30;border-radius:12px;padding:28px;width:100%;max-width:380px}
  h2{margin:0 0 4px;color:#c4b5fd;font-size:20px}
  p{margin:0 0 20px;font-size:12px;color:#9ca3af}
  label{display:block;font-size:12px;font-weight:600;margin:12px 0 6px}
  input[type=email],input[type=password]{width:100%;padding:10px;border-radius:6px;border:1px solid #3a3a42;background:#e8f0fe;color:#111;font-size:13px}
  .chk{display:flex;align-items:center;gap:6px;font-size:12px;margin:14px 0}
  button{width:100%;background:#7c3aed;color:#fff;border:0;border-radius:8px;padding:11px;font-weight:700;font-size:13px;cursor:pointer}
  .err{background:#450a0a;border:1px solid #dc2626;color:#fca5a5;padding:10px 12px;border-radius:8px;margin-bottom:12px;font-size:12px}
</style>
</head>
<body>
  <form class="box" method="POST" action="{{ url('/login') }}">
    @csrf
    <h2>🏥 UKS Sekolah</h2>
    <p>Silakan login untuk masuk ke panel petugas UKS.</p>

    @if($errors->any())
      <div class="err">{{ $errors->first() }}</div>
    @endif

    <label>Email</label>
    <input type="email" name="email" value="{{ old('email') }}" required autofocus>

    <label>Password</label>
    <input type="password" name="password" required>

    <label class="chk"><input type="checkbox" name="remember"> Ingat saya</label>

    <button type="submit">Masuk</button>
  </form>
</body>
</html>