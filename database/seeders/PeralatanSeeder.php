<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Peralatan;

class PeralatanSeeder extends Seeder
{
    public function run(): void
    {
        $peralatan = [
            [
                'nama_peralatan' => 'Laptop Asus',
                'kategori'       => 'Laptop',
                'jumlah_stok'    => 10,
                'kondisi'        => 'baik',
            ],
            [
                'nama_peralatan' => 'Mouse Logitech',
                'kategori'       => 'Aksesoris',
                'jumlah_stok'    => 15,
                'kondisi'        => 'baik',
            ],
            [
                'nama_peralatan' => 'Keyboard Mechanical',
                'kategori'       => 'Aksesoris',
                'jumlah_stok'    => 8,
                'kondisi'        => 'baik',
            ],
        ];

        foreach ($peralatan as $data) {
            Peralatan::create($data);
        }
    }
}