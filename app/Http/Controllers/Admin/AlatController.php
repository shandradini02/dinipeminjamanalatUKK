<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function index()
    {
        $alat = Alat::all();

        return view('admin.alat.index', compact('alat'));
    }

    public function store(Request $request)
    {
        Alat::create($request->all());

        return back();
    }

    public function update(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);

        $alat->update($request->all());

        return back();
    }

    public function destroy($id)
    {
        Alat::destroy($id);

        return back();
    }
}