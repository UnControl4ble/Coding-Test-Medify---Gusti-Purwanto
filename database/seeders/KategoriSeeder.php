<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run()
    {
        $kategoris = [
            ['nama' => 'High Alert (Kewaspadaan Tinggi)', 'kode' => 'OBT-01'],
            ['nama' => 'LASA / NORUM', 'kode' => 'OBT-02'],
            ['nama' => 'Narkotika & Psikotropika', 'kode' => 'OBT-03'],
            ['nama' => 'Antibiotik', 'kode' => 'OBT-04'],
            ['nama' => 'Analgesik / Antipiretik', 'kode' => 'OBT-05'],
            ['nama' => 'Vitamin & Suplemen', 'kode' => 'OBT-06'],
            ['nama' => 'Obat Bebas (Hijau)', 'kode' => 'OBT-07'],
            ['nama' => 'Obat Bebas Terbatas (Biru)', 'kode' => 'OBT-08'],
            ['nama' => 'Obat Keras (Merah)', 'kode' => 'OBT-09'],
            ['nama' => 'Obat Tradisional / Herbal', 'kode' => 'OBT-10'],
            ['nama' => 'Disposable (Habis Pakai)', 'kode' => 'ALK-01'],
            ['nama' => 'Peralatan Bedah', 'kode' => 'ALK-02'],
            ['nama' => 'Alat Bantu Jalan', 'kode' => 'ALK-03'],
            ['nama' => 'Alat Ukur Medis', 'kode' => 'ALK-04'],
            ['nama' => 'Perawatan Luka', 'kode' => 'ALK-05'],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }
    }
}
