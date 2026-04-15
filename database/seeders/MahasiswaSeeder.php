<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::create([
            'nim'            => '24091397103',
            'nama'           => 'Faiz Maulana',
            'jenis_kelamin'  => 'L',
            'alamat'         => 'Jl. Kembangan , Kediri',
            'tanggal_lahir'  => '2005-12-10',
            'program_studi'  => 'Teknik Informatika',
            'angkatan'       => 2024,
            'email'          => 'maul@email.com',
            'status'         => 'Aktif',
            'agama'          => 'Islam',
        ]);

        Mahasiswa::factory()->count(20)->create();
    }

}