<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengguna;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        $pengguna = [
            [
                'nama'    => 'Ahmad Fauzan',
                'kelas'   => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'no_hp'   => '081234567890',
            ],
            [
                'nama'    => 'Rizky Pratama',
                'kelas'   => 'XI PPLG 2',
                'jurusan' => 'PPLG',
                'no_hp'   => '081234567891',
            ],
            [
                'nama'    => 'Dinda Putri',
                'kelas'   => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'no_hp'   => '081234567892',
            ],
        ];

        foreach ($pengguna as $data) {
            Pengguna::create($data);
        }
    }
}

//PenggunaSeeder.php → mengisi 3 data pengguna (Ahmad Fauzan, Rizky Pratama, Dinda Putri)