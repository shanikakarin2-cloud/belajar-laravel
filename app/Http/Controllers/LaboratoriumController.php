<?php

namespace App\Http\Controllers;

use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    public function index()
    {
        $labs = Laboratorium::ambilSemuaLab();

        $total_pc = 0;
        foreach ($labs as $item) {
            $total_pc += $item['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul_halaman' => 'Direktori Laboratorium Komputer Kampus',
            'data_lab' => $labs,
            'total_pc' => $total_pc,
            'filter_aktif' => 'Semua',
        ]);
    }

    public function detail($kode)
    {
        $lab = Laboratorium::cariKodeLab($kode);

        if (!$lab) {
            abort(404, 'Data Laboratorium dengan kode tersebut tidak ditemukan.');
        }

        return view('lab_detail', [
            'lab' => $lab,
        ]);
    }

    public function statusLab($status = 'Tersedia')
    {
        $labs = Laboratorium::filterBerdasarkanStatus($status);

        $total_pc = 0;
        foreach ($labs as $item) {
            $total_pc += $item['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul_halaman' => 'Direktori Laboratorium Komputer Kampus',
            'data_lab' => $labs,
            'total_pc' => $total_pc,
            'filter_aktif' => $status,
        ]);
    }
}