<!DOCTYPE html>
<html>
<head><title>Login E-Perpustakaan</title>
<style>body{font-family:sans-serif;background:#f0f4f8;display:flex;justify-content:center;padding:40px}.card{background:#fff;padding:30px;border-radius:12px;width:360px;box-shadow:0 4px 12px rgba(0,0,0,.1)}input{width:100%;padding:10px;margin:8px 0;border:1px solid #ddd;border-radius:8px}button{width:100%;padding:12px;background:#2563eb;color:#fff;border:none;border-radius:8px;cursor:pointer}.sukses{background:#d1fae5;padding:10px;border-radius:8px}.error{color:red;font-size:13px}</style>
</head>
<body>
<div class="card">
<h2>Login E-Perpustakaan</h2>
@if(session('sukses'))<div class="sukses">{{ session('sukses') }}</div>@endif
<form method="POST" action="{{ url('/perpus/login') }}">
@csrf
<label>Email</label>
<input type="email" name="email" value="{{ old('email') }}" required>
<label>Password</label>
<input type="password" name="password" required>
@error('email')<div class="error">{{ $message }}</div>@enderror
<button type="submit">Masuk (Login)</button>
</form>
<p>Belum punya akun? <a href="{{ url('/perpus/register') }}">Daftar Akun Baru</a></p>
</div>
</body>
</html>