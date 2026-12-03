<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Katalog TokoKita - E-Commerce</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #fff7ed; padding: 30px; }
.container { max-width: 900px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
h2 { color: #1e293b; margin-top: 0; border-bottom: 2px solid #f97316; padding-bottom: 10px; }
table { width: 100%; border-collapse: collapse; margin-top: 15px; }
th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
th { background: #1e293b; color: white; }
.btn { padding: 6px 12px; background: #16a34a; color: white; text-decoration: none; border-radius: 4px; font-size: 13px; margin-right: 5px; }
.btn-debug { background: #9333ea; }
.badge-habis { background: #dc2626; color: white; padding: 2px 8px; border-radius: 10px; font-size: 12px; }
</style>
</head>
<body>
<div class="container">
<h2>TokoKita - Katalog Produk & Simulasi Transaksi</h2>
<p>Pilih produk untuk uji hitung total transaksi, error handling, dan debugging:</p>
<table>
<thead>
<tr><th>Kode</th><th>Nama Produk</th><th>Harga</th><th>Stok</th><th>Diskon</th><th>Aksi Uji Coba</th></tr>
</thead>
<tbody>
@foreach ($produk as $kode => $item)
<tr>
<td><b>{{ $kode }}</b></td>
<td>{{ $item['nama'] }}</td>
<td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
<td>
@if ($item['stok'] == 0)
<span class="badge-habis">Habis</span>
@else
{{ $item['stok'] }}
@endif
</td>
<td>{{ $item['diskon_persen'] }}%</td>
<td>
<a href="{{ url('/toko/hitung/' . $kode . '?jumlah=1') }}" class="btn">Hitung Total (1 pcs)</a>
<a href="{{ url('/toko/hitung/' . $kode . '?debug=1') }}" class="btn btn-debug">Debug dd()</a>
</td>
</tr>
@endforeach
</tbody>
</table>
<p style="margin-top: 20px; font-size: 14px;">
<b>Uji Stok Habis:</b> <a href="{{ url('/toko/hitung/PRD-003?jumlah=1') }}">Klik Keyboard (stok 0)</a> <br>
<b>Uji Jumlah 0:</b> <a href="{{ url('/toko/hitung/PRD-001?jumlah=0') }}">Klik Laptop jumlah 0</a> <br>
<b>Uji Error 404:</b> <a href="{{ url('/toko/hitung/PRD-999') }}">Klik Kode Produk Palsu (PRD-999)</a>
</p>
</div>
</body>
</html>