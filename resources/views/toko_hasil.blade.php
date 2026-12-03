<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Transaksi - {{ $item['nama'] }}</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #fff7ed; padding: 40px; }
.card { max-width: 550px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
h2 { margin-top: 0; color: #1e293b; border-bottom: 2px solid #eee; padding-bottom: 10px; }
.alert-error { background: #f8d7da; color: #721c24; border-left: 5px solid #dc3545; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
.alert-sukses { background: #d4edda; color: #155724; border-left: 5px solid #28a745; padding: 15px; border-radius: 5px; margin-top: 15px; }
.btn { display: inline-block; margin-top: 20px; padding: 8px 16px; background: #1e293b; color: white; text-decoration: none; border-radius: 5px; }
</style>
</head>
<body>
<div class="card">
<h2>Struk Transaksi TokoKita</h2>
@if ($pesan_error)
<div class="alert-error">
<b>Peringatan Sistem (Tertangkap Blok Try-Catch):</b><br>
{{ $pesan_error }}
</div>
@endif
<p><b>Kode:</b> {{ $kode }}</p>
<p><b>Produk:</b> {{ $item['nama'] }}</p>
<p><b>Harga Satuan:</b> Rp {{ number_format($item['harga'], 0, ',', '.') }}</p>
<p><b>Diskon:</b> {{ $item['diskon_persen'] }}%</p>
<p><b>Jumlah:</b> {{ $jumlah }} pcs</p>
@if (!$pesan_error)
<div class="alert-sukses">
<b>Harga Setelah Diskon: Rp {{ number_format($harga_setelah_diskon, 0, ',', '.') }}</b><br>
Subtotal: Rp {{ number_format($subtotal, 0, ',', '.') }}<br>
Ongkir: Rp {{ number_format($ongkir, 0, ',', '.') }}<br>
<b>Total Bayar: Rp {{ number_format($total, 0, ',', '.') }}</b>
</div>
@endif
<a href="{{ url('/toko') }}" class="btn">&laquo; Kembali ke Katalog</a>
</div>
</body>
</html>