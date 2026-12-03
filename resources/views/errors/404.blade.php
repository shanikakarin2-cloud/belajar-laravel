<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>404 - Tidak Ditemukan | TokoKita</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #fff7ed; text-align: center; padding-top: 80px; color: #333; }
.error-card { max-width: 500px; margin: auto; background: white; padding: 35px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 5px solid #f97316; }
h1 { font-size: 64px; margin: 0; color: #f97316; }
h3 { margin-top: 10px; color: #1e293b; }
p { color: #666; line-height: 1.6; }
.pesan-khusus { background: #ffedd5; color: #9a3412; padding: 10px; border-radius: 6px; font-weight: bold; margin: 15px 0; }
.btn { display: inline-block; margin-top: 15px; padding: 10px 20px; background: #1e293b; color: white; text-decoration: none; border-radius: 6px; }
</style>
</head>
<body>
<div class="error-card">
<h1>404</h1>
<h3>Oops! Produk / Halaman Tidak Ditemukan</h3>
@if ($exception->getMessage())
<div class="pesan-khusus">
Detail: {{ $exception->getMessage() }}
</div>
@else
<p>Alamat URL yang kamu tuju tidak tersedia di TokoKita.</p>
@endif
<a href="{{ url('/toko') }}" class="btn">&laquo; Kembali ke Katalog Toko</a>
</div>
</body>
</html>