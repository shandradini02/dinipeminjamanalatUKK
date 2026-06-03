<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('peminjamans')->insert([

            [
                'user_id' => 3,
                'alat_id' => 1,
                'tanggal_pinjam' => now(),
                'tanggal_kembali' => now()->addDays(3),
                'jumlah' => 1,
                'status' => 'dipinjam',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}