<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;

class PengembalianController extends Controller
{
    public function kembali($id)
    {
        $pinjam = Peminjaman::findOrFail($id);

        $pinjam->status = 'dikembalikan';
        $pinjam->save();

        return back();
    }
}