<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("siswas")->insert([
        [
            'nama' => 'Haikal',
            'kelas' => 'X',
            'alamat'=> 'Jl. Soekarno-Hatta',
        ],
        [
            'nama' => 'Hairul',
            'kelas' => 'XI',
            'alamat'=> 'Jl.Hamid',
        ],
        [
            'nama' => 'Khairul Anwar',
            'kelas' => 'XII',
            'alamat'=> 'Jl. Jalan',
        ],
        ]);
    }
}
