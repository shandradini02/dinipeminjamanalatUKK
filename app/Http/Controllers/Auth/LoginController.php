<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // tampilkan halaman login
    public function index()
    {
        return view('auth.login');
    }

    // proses login
    public function login(Request $request)
    {
        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            $user = Auth::user();

            // redirect berdasarkan role
            if ($user->role == 'admin') {
                return redirect('/admin/dashboard');
            }

            if ($user->role == 'peminjam') {
                return redirect('/peminjam/dashboard');
            }

            if ($user->role == 'petugas') {
                return redirect('/petugas/dashboard');
            }
        }

        return back()->with('error', 'Login gagal');
    }
}