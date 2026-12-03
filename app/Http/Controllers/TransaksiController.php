<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TransaksiController extends Controller
{
    // Data produk pura-pura (simulasi database toko)
    private $produk = [
        'PRD-001' => ['nama' => 'Laptop ASUS VivoBook', 'harga' => 8500000, 'stok' => 10, 'diskon_persen' => 10],
        'PRD-002' => ['nama' => 'Mouse Logitech', 'harga' => 250000, 'stok' => 50, 'diskon_persen' => 0],
        'PRD-003' => ['nama' => 'Keyboard Mechanical', 'harga' => 750000, 'stok' => 0, 'diskon_persen' => 5],
    ];

    // Halaman katalog
    public function index()
    {
        return view('toko_index', ['produk' => $this->produk]);
    }

    // Halaman detail + hitung total (ini fitur utama yang dikasih try-catch)
    public function hitung(Request $request, $kode)
    {
        // 1. Error Handling 404 - kalau kode produk ga ada
        if (!isset($this->produk[$kode])) {
            Log::warning("Percobaan akses kode produk tidak terdaftar: " . $kode);
            abort(404, "Produk dengan kode {$kode} tidak ditemukan di katalog TokoKita.");
        }

        $item = $this->produk[$kode];
        $jumlah = (int) $request->query('jumlah', 1);

        // 2. Debugging dengan dd() - kalau ?debug=1
        if ($request->query('debug') == '1') {
            dd([
                'INFO_DEBUG' => 'Cek data mentah sebelum hitung total',
                'kode' => $kode,
                'produk' => $item,
                'jumlah_diminta' => $jumlah,
            ]);
        }

        // 3. Error Handling try-catch untuk perhitungan
        try {
            // BUG 1 yang sudah diperbaiki: Validasi jumlah tidak boleh 0 / negatif
            if ($jumlah <= 0) {
                throw new \Exception("Jumlah pembelian tidak boleh 0 atau negatif. Minimal 1 barang.");
            }

            // BUG 2 yang sudah diperbaiki: Validasi stok habis
            if ($jumlah > $item['stok']) {
                throw new \Exception("Stok tidak cukup! Stok tersedia hanya {$item['stok']}, kamu minta {$jumlah}.");
            }

            // Rumus yang BENAR (sebelum diperbaiki: Harga + Diskon, salah!)
            // Yang benar: Harga - Diskon
            $harga = $item['harga'];
            $diskon = $harga * ($item['diskon_persen'] / 100);
            $harga_setelah_diskon = $harga - $diskon;
            $subtotal = $harga_setelah_diskon * $jumlah;
            $ongkir = ($subtotal >= 500000) ? 0 : 20000; // Gratis ongkir kalau >= 500rb
            $total = $subtotal + $ongkir;

            Log::info("Berhasil hitung transaksi kode: {$kode}", ['total' => $total, 'jumlah' => $jumlah]);

            return view('toko_hasil', [
                'kode' => $kode,
                'item' => $item,
                'jumlah' => $jumlah,
                'harga_setelah_diskon' => $harga_setelah_diskon,
                'subtotal' => $subtotal,
                'ongkir' => $ongkir,
                'total' => $total,
                'pesan_error' => null
            ]);

        } catch (\Throwable $e) {
            Log::error("Error Hitung Transaksi kode {$kode}: " . $e->getMessage());

            return view('toko_hasil', [
                'kode' => $kode,
                'item' => $item,
                'jumlah' => $jumlah,
                'harga_setelah_diskon' => 0,
                'subtotal' => 0,
                'ongkir' => 0,
                'total' => 0,
                'pesan_error' => $e->getMessage()
            ]);
        }
    }
}