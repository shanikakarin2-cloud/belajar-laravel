<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProyekMandiriTest extends TestCase
{
    // 1. Positive Test - Halaman utama proyek berhasil diakses
    public function test_halaman_katalog_toko_dapat_diakses(): void
    {
        $response = $this->get('/toko');
        $response->assertStatus(200);
        $response->assertSee('TokoKita');
        $response->assertSee('Laptop ASUS VivoBook');
    }

    // 2. Positive Test - Hitung total normal akurat
    // Laptop 8.500.000 - diskon 10% = 7.650.000 x 1 + ongkir 0 (karena >= 500rb) = 7.650.000
    public function test_hitung_total_transaksi_normal_akurat(): void
    {
        $response = $this->get('/toko/hitung/PRD-001?jumlah=1');
        $response->assertStatus(200);
        $response->assertSee('7.650.000');
        $response->assertSee('Total Bayar');
    }

    // 3. Exception Test - Stok habis tidak crash, muncul pesan try-catch
    public function test_error_handling_saat_stok_habis(): void
    {
        $response = $this->get('/toko/hitung/PRD-003?jumlah=1');
        $response->assertStatus(200);
        $response->assertSee('Stok tidak cukup');
    }

    // 4. Exception Test - Jumlah 0 tidak crash
    public function test_error_handling_saat_jumlah_nol(): void
    {
        $response = $this->get('/toko/hitung/PRD-001?jumlah=0');
        $response->assertStatus(200);
        $response->assertSee('Jumlah pembelian tidak boleh 0');
    }

    // 5. Negative Test - Kode palsu balik 404
    public function test_kode_produk_palsu_menampilkan_404(): void
    {
        $response = $this->get('/toko/hitung/PRD-999');
        $response->assertStatus(404);
    }
}