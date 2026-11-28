<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasaiswaSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::create([
            'nim' => '251011701132',
            'nama' => 'Nur Komala Murti',
            'jk' => 'P',
            'prodi' => 'Sistem Informasi',
            'no_telp' => '08969797777',
            'alamat' => 'Bojong, Tangerang'
        ]);
    }
}