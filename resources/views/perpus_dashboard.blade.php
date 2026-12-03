<!DOCTYPE html>
<html>
<head><title>Dashboard Perpus</title>
<style>body{font-family:sans-serif;background:#f0f4f8;padding:40px}.card{background:#fff;padding:30px;border-radius:12px;max-width:600px;margin:auto}.badge{padding:6px 12px;border-radius:20px;color:#fff}.pustakawan{background:#f59e0b}.anggota{background:#10b981}.btn{display:inline-block;padding:10px 16px;background:#2563eb;color:#fff;text-decoration:none;border-radius:8px;margin:6px 4px}.btn-logout{padding:10px 16px;background:#ef4444;color:#fff;border:none;border-radius:8px;cursor:pointer}</style>
</head>
<body>
<div class="card">
<h2>Dashboard E-Perpustakaan</h2>
<p>Selamat Datang, <b>{{ Auth::user()->name }}</b>!</p>
<p>Email: {{ Auth::user()->email }}</p>
<p>Role: <span class="badge {{ Auth::user()->role }}">{{ strtoupper(Auth::user()->role) }}</span></p>
<hr>
<h4>Menu:</h4>
<a href="{{ url('/perpus/kelola-buku') }}" class="btn">Kelola Buku (Pustakawan)</a>
<a href="{{ url('/perpus/pinjam-buku') }}" class="btn">Pinjam Buku (Anggota)</a>
<hr>
<form method="POST" action="{{ url('/perpus/logout') }}">
@csrf
<button type="submit" class="btn-logout">Keluar (Logout)</button>
</form>
</div>
</body>
</html>