<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $buku = [
            [
                'judul' => 'Pemrograman Dasar',
                'pengarang' => 'Almira',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2020,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'judul' => 'Laut Bercerita',
                'pengarang' => 'Leila S. Chudori',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2026,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];
        DB::table('buku')->insert($buku);
    }
}
