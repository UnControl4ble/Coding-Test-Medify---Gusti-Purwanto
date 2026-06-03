<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MasterItem;

class MasterItemSeeder extends Seeder
{
    public function run()
    {
        $item1 = MasterItem::create([
            'kode' => '00001',
            'nama' => 'Paracetamol 500mg',
            'harga_beli' => 5000,
            'laba' => 20,
            'supplier' => 'Bukulapuk',
            'jenis' => 'Obat',
            'kategori' => '[]', // Ubah null menjadi '[]'
            'foto' => null,
        ]);

        $item2 = MasterItem::create([
            'kode' => '00002',
            'nama' => 'Amoxicillin Sirup',
            'harga_beli' => 12000,
            'laba' => 25,
            'supplier' => 'Tokopaedi',
            'jenis' => 'Obat',
            'kategori' => '[]', // Ubah null menjadi '[]'
            'foto' => null,
        ]);

        $item3 = MasterItem::create([
            'kode' => '00003',
            'nama' => 'Jarum Suntik 3cc',
            'harga_beli' => 2500,
            'laba' => 30,
            'supplier' => 'TokoBagas',
            'jenis' => 'Alkes',
            'kategori' => '[]', // Ubah null menjadi '[]'
            'foto' => null,
        ]);

        // Menyisipkan relasi ke tabel pivot
        $item1->kategoris()->sync([1, 5, 7]);
        $item2->kategoris()->sync([4, 9]);
        $item3->kategoris()->sync([11]);
    }
}
