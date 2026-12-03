<?php

namespace App\Models;

class Laboratorium
{
    private static $daftar_lab = [
        [
            'kode_lab' => 'LAB01',
            'nama_lab' => 'Lab Pemrograman Dasar',
            'penanggung_jawab' => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc' => 30,
            'status' => 'Tersedia',
            'fasilitas' => '30 Unit PC, Proyektor, AC, WiFi',
        ],
        [
            'kode_lab' => 'LAB02',
            'nama_lab' => 'Lab Jaringan Komputer',
            'penanggung_jawab' => 'Dr. Budi Santoso, M.Kom.',
            'kapasitas_pc' => 25,
            'status' => 'Tersedia',
            'fasilitas' => '25 Unit PC, Router, Switch, Kabel LAN, Proyektor',
        ],
        [
            'kode_lab' => 'LAB03',
            'nama_lab' => 'Lab Multimedia & Game',
            'penanggung_jawab' => 'Rina Wijaya, S.Kom., M.T.',
            'kapasitas_pc' => 20,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '20 Unit PC Spesifikasi Tinggi, VR Headset, Drawing Tablet',
        ],
        [
            'kode_lab' => 'LAB04',
            'nama_lab' => 'Lab Basis Data & Server',
            'penanggung_jawab' => 'Andi Pratama, S.Kom., M.T.',
            'kapasitas_pc' => 28,
            'status' => 'Tersedia',
            'fasilitas' => '28 Unit PC, Server Rack, UPS, AC',
        ],
        [
            'kode_lab' => 'LAB05',
            'nama_lab' => 'Lab Kecerdasan Buatan (AI)',
            'penanggung_jawab' => 'Dr. Budi Santoso, M.Kom.',
            'kapasitas_pc' => 22,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '22 Unit PC + GPU, Proyektor, Whiteboard Interaktif',
        ],
    ];

    public static function ambilSemuaLab()
    {
        return self::$daftar_lab;
    }

    public static function cariKodeLab($kode)
    {
        foreach (self::$daftar_lab as $lab) {
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }
        return null;
    }

    public static function filterBerdasarkanStatus($status)
    {
        // Biar URL /status/Maintenance tetap ketemu 'Sedang Maintenance'
        if (strtolower($status) === 'maintenance') {
            $status = 'Sedang Maintenance';
        }

        $hasil = [];
        foreach (self::$daftar_lab as $lab) {
            if (strtolower($lab['status']) === strtolower($status)) {
                $hasil[] = $lab;
            }
        }
        return $hasil;
    }
}