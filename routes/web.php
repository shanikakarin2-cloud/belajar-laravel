<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaporanPerpusController;
use App\Http\Controllers\KeamananController;

Route::get('/', function () {
    return view('welcome');
});

// ===== TUGAS PERTEMUAN 13 - Mata Kuliah =====
Route::prefix('matakuliah')->group(function () {
    Route::get('/', [MataKuliahController::class, 'index']);
    Route::get('/{kode}', [MataKuliahController::class, 'detail']);
});

// ===== TUGAS PERTEMUAN 13 - Laboratorium =====
Route::prefix('laboratorium')->group(function () {
    Route::get('/', [LaboratoriumController::class, 'index']);
    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);
    Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab']);
});

// ===== PERTEMUAN 14 - LATIHAN Portal Akademik =====
Route::get('/register', [AuthController::class, 'tampilRegister']);
Route::post('/register', [AuthController::class, 'prosesRegister']);

Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/panel-admin', function () {
        return "<h1>Panel Ruang Server Admin</h1><p>Halo Admin! Kamu memiliki hak akses penuh di halaman ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:admin');

    Route::get('/krs-mahasiswa', function () {
        return "<h1>Halaman Pengisian KRS Mahasiswa</h1><p>Silakan pilih mata kuliah sesuai peminatan kamu semester ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:mahasiswa');
});

// ===== PERTEMUAN 14 - TUGAS E-Perpustakaan =====
Route::prefix('perpus')->group(function () {
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);

    Route::get('/login', [PerpusAuthController::class, 'login']);
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [PerpusAuthController::class, 'dashboard']);
        Route::post('/logout', [PerpusAuthController::class, 'logout']);

        Route::get('/kelola-buku', function () {
            return "<h1>Kelola Buku Perpustakaan</h1><p>Halo Pustakawan! Kamu bisa menambah, mengedit, dan menghapus data buku di sini.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
        })->middleware('role:pustakawan');

        Route::get('/pinjam-buku', function () {
            return "<h1>Pinjam Buku Perpustakaan</h1><p>Halo Anggota! Silakan pilih buku yang ingin kamu pinjam.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
        })->middleware('role:anggota');
    });
});

// ===== PERTEMUAN 15 - LATIHAN API =====
Route::get('/client-mahasiswa', function () {
    return view('client_mahasiswa');
});

// ===== PERTEMUAN 15 - TUGAS =====
Route::get('/perpus/katalog-api', function () {
    return view('perpus_katalog_api');
});

// ===== PERTEMUAN16 - LATIHAN NILAI AKADEMIK =====
Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});

// ===== PERTEMUAN 16 - TUGAS =====
Route::prefix('toko')->group(function () {
    Route::get('/', [TransaksiController::class, 'index']);
    Route::get('/hitung/{kode}', [TransaksiController::class, 'hitung']);
});

// ===== PERTEMUAN 17 - LATIHAN =====
Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
});

// ===== PERTEMUAN 17 - TUGAS =====
Route::prefix('laporan-perpus')->group(function () {
    Route::get('/', [LaporanPerpusController::class, 'index']);
    Route::get('/pdf', [LaporanPerpusController::class, 'exportPdf']);
    Route::get('/excel', [LaporanPerpusController::class, 'exportExcel']);
});

// ===== PERTEMUAN 18 - FITUR KONTAK & TENTANG (Branch fitur-kontak) =====
Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');


Route::prefix('lab-keamanan')->group(function () {
    Route::get('/', [KeamananController::class, 'index']);
    Route::post('/komentar', [KeamananController::class, 'simpanKomentar']);
});