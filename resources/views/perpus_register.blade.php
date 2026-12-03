<!DOCTYPE html>
<html>
<head><title>Register E-Perpustakaan</title>
<style>body{font-family:sans-serif;background:#f0f4f8;display:flex;justify-content:center;padding:40px}.card{background:#fff;padding:30px;border-radius:12px;width:360px;box-shadow:0 4px 12px rgba(0,0,0,.1)}input,select{width:100%;padding:10px;margin:8px 0;border:1px solid #ddd;border-radius:8px}button{width:100%;padding:12px;background:#2563eb;color:#fff;border:none;border-radius:8px;cursor:pointer}.error{color:red;font-size:13px}</style>
</head>
<body>
<div class="card">
<h2>Daftar E-Perpustakaan</h2>
<form method="POST" action="{{ url('/perpus/register') }}">
@csrf
<label>Nama Lengkap</label>
<input type="text" name="name" value="{{ old('name') }}" required>
<label>Email</label>
<input type="email" name="email" value="{{ old('email') }}" required>
<label>Password</label>
<input type="password" name="password" required>
<label>Role</label>
<select name="role" required>
<option value="pustakawan">Pustakawan</option>
<option value="anggota">Anggota</option>
</select>
@error('email')<div class="error">{{ $message }}</div>@enderror
<button type="submit">Daftar Sekarang</button>
</form>
<p>Sudah punya akun? <a href="{{ url('/perpus/login') }}">Login di sini</a></p>
</div>
</body>
</html>