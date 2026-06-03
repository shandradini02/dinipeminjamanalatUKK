<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlatSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('alats')->insert([

            [
                'kategori_id' => 1,
                'nama_alat' => 'Laptop ASUS',
                'kode_alat' => 'ALT001',
                'stok' => 5,
                'deskripsi' => 'Laptop untuk peminjaman',
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'kategori_id' => 2,
                'nama_alat' => 'Bola Futsal',
                'kode_alat' => 'ALT002',
                'stok' => 10,
                'deskripsi' => 'Bola futsal standar',
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'kategori_id' => 3,
                'nama_alat' => 'Tenda Camping',
                'kode_alat' => 'ALT003',
                'stok' => 3,
                'deskripsi' => 'Tenda kapasitas 4 orang',
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}