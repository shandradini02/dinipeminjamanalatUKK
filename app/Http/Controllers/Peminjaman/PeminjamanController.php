<?php

namespace App\Http\Controllers\Peminjaman;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $alat = Alat::all();

        return view('peminjaman.index', compact('alat'));
    }

    public function store(Request $request)
    {
        Peminjaman::create([
            'user_id' => auth()->user()->id,
            'alat_id' => $request->alat_id,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => $request->tanggal_kembali,
            'jumlah' => $request->jumlah,
            'status' => 'pending'
        ]);

        return back();
    }
}