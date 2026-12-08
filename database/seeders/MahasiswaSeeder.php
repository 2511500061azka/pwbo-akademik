<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    // 4 data contoh sesuai modul + 20 data acak dari factory
    public function run(): void
    {
        Mahasiswa::create([
            'jurusan_id' => 1,
            'nim' => '2401234',
            'nama' => 'Andi Saputra',
            'angkatan' => 2023,
            'semester' => 6,
            'alamat' => 'Jl. Merdeka No. 1',
        ]);

        Mahasiswa::factory(29)->create();
    }
}
