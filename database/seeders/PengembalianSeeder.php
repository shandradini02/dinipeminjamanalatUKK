<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PengembalianSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pengembalians')->insert([

            [
                'peminjaman_id' => 1,
                'tanggal_pengembalian' => now(),
                'kondisi_alat' => 'baik',
                'denda' => 0,
                'catatan' => 'Dikembalikan dengan baik',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}