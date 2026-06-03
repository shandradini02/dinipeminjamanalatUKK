<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kategoris')->insert([
            [
                'nama_kategori' => 'Elektronik',
                'deskripsi' => 'Peralatan elektronik',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nama_kategori' => 'Olahraga',
                'deskripsi' => 'Peralatan olahraga',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nama_kategori' => 'Outdoor',
                'deskripsi' => 'Peralatan outdoor',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}