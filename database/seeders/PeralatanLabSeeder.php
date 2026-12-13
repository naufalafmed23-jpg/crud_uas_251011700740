<?php

namespace Database\Seeders;

use App\Models\PeralatanLab;
use Illuminate\Database\Seeder;

class PeralatanLabSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'kode_alat' => 'LAB-001',
                'gambar'    => 'images/peralatan/Mikroskop Binokuler.jpg',
                'nama_alat' => 'Mikroskop Binokuler',
                'jenis'     => 'Optik / Biologi',
                'kondisi'   => 'Baik',
                'lokasi'    => 'Lab Biologi Lt. 2',
            ],
            [
                'kode_alat' => 'LAB-002',
                'gambar'    => 'images/peralatan/Osiloskop Digital.jpg',
                'nama_alat' => 'Osiloskop Digital',
                'jenis'     => 'Elektronika',
                'kondisi'   => 'Baik',
                'lokasi'    => 'Lab Elektronika Lt. 1',
            ],
            [
                'kode_alat' => 'LAB-003',
                'gambar'    => 'images/peralatan/Neraca Analitik Digital.jpg',
                'nama_alat' => 'Neraca Analitik Digital',
                'jenis'     => 'Pengukuran / Kimia',
                'kondisi'   => 'Perlu Kalibrasi',
                'lokasi'    => 'Lab Kimia Lt. 1',
            ],
            [
                'kode_alat' => 'LAB-004',
                'gambar'    => 'images/peralatan/Multimeter Digital.jpg',
                'nama_alat' => 'Multimeter Digital',
                'jenis'     => 'Elektronika',
                'kondisi'   => 'Baik',
                'lokasi'    => 'Lab Jaringan & Hardware',
            ],
            [
                'kode_alat' => 'LAB-005',
                'gambar'    => 'images/peralatan/Centrifuge.jpg',
                'nama_alat' => 'Sentrifugasi Lab (Centrifuge)',
                'jenis'     => 'Laboratorium',
                'kondisi'   => 'Rusak Ringan',
                'lokasi'    => 'Lab Biologi Lt. 2',
            ],
            [
                'kode_alat' => 'LAB-006',
                'gambar'    => 'images/peralatan/Power Supply DC.webp',
                'nama_alat' => 'Power Supply DC Variabel',
                'jenis'     => 'Elektronika',
                'kondisi'   => 'Baik',
                'lokasi'    => 'Lab Elektronika Lt. 1',
            ],
        ];

        foreach ($items as $item) {
            PeralatanLab::updateOrCreate(
                ['kode_alat' => $item['kode_alat']],
                $item
            );
        }
    }
}