<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanPerpusController extends Controller
{
    // Data Buku Perpus
    private function ambilDataBuku($kategori = 'Semua')
    {
        $semua_data = [
            [
                'kode' => 'BK-001',
                'judul' => 'Pemrograman Web dengan Laravel',
                'pengarang' => 'Andi Prasetyo',
                'kategori' => 'Teknologi',
                'stok' => 12,
                'tahun' => 2024
            ],
            [
                'kode' => 'BK-002',
                'judul' => 'Dasar-Dasar Jaringan Komputer',
                'pengarang' => 'Budi Santoso',
                'kategori' => 'Teknologi',
                'stok' => 8,
                'tahun' => 2023
            ],
            [
                'kode' => 'BK-003',
                'judul' => 'Matematika Diskrit',
                'pengarang' => 'Siti Rahma',
                'kategori' => 'Sains',
                'stok' => 15,
                'tahun' => 2022
            ],
            [
                'kode' => 'BK-004',
                'judul' => 'Sejarah Indonesia Modern',
                'pengarang' => 'Ahmad Hidayat',
                'kategori' => 'Sejarah',
                'stok' => 5,
                'tahun' => 2021
            ],
            [
                'kode' => 'BK-005',
                'judul' => 'Fisika Dasar untuk Informatika',
                'pengarang' => 'Dewi Lestari',
                'kategori' => 'Sains',
                'stok' => 10,
                'tahun' => 2024
            ],
        ];

        if ($kategori !== 'Semua') {
            return array_values(array_filter($semua_data, function ($item) use ($kategori) {
                return $item['kategori'] === $kategori;
            }));
        }

        return $semua_data;
    }

    private function hitungRekap($buku)
    {
        $total_buku = count($buku);
        $total_stok = 0;
        foreach ($buku as $item) {
            $total_stok += $item['stok'];
        }

        return [
            'total_buku' => $total_buku,
            'total_stok' => $total_stok,
        ];
    }

    // 1. Halaman Laporan /laporan-perpus
    public function index(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $buku = $this->ambilDataBuku($kategori);
        $rekap = $this->hitungRekap($buku);

        return view('laporan_perpus_index', [
            'buku' => $buku,
            'kategori_aktif' => $kategori,
            'rekap' => $rekap
        ]);
    }

    // 2. Export PDF
    public function exportPdf(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $mode = $request->query('mode', 'download');

        $buku = $this->ambilDataBuku($kategori);
        $rekap = $this->hitungRekap($buku);

        $pdf = Pdf::loadView('laporan_perpus_pdf', [
            'buku' => $buku,
            'kategori_aktif' => $kategori,
            'rekap' => $rekap,
            'tanggal_cetak' => date('d F Y')
        ])->setPaper('a4', 'portrait');

        $nama_file = 'Laporan-Perpus-' . $kategori . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }

        return $pdf->download($nama_file);
    }

    // 3. Export Excel / CSV
    public function exportExcel(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $buku = $this->ambilDataBuku($kategori);
        $rekap = $this->hitungRekap($buku);

        $nama_file = 'Laporan-Perpus-' . $kategori . '-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($buku, $rekap) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar rapi di Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['No', 'Kode Buku', 'Judul', 'Pengarang', 'Kategori', 'Stok', 'Tahun'], ';');

            $no = 1;
            foreach ($buku as $row) {
                fputcsv($handle, [
                    $no++,
                    $row['kode'],
                    $row['judul'],
                    $row['pengarang'],
                    $row['kategori'],
                    $row['stok'],
                    $row['tahun']
                ], ';');
            }

            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', 'TOTAL JENIS BUKU', '', $rekap['total_buku']], ';');
            fputcsv($handle, ['', '', '', 'TOTAL STOK BUKU', '', $rekap['total_stok']], ';');

            fclose($handle);
        }, $nama_file, $headers);
    }
}