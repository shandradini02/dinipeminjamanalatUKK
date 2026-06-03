<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('landing');
})->name('landing');


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {
    return view('auth.login');
})->name('login');


/*
|--------------------------------------------------------------------------
| PROSES LOGIN
|--------------------------------------------------------------------------
*/

Route::post('/login', function (Request $request) {

    $request->validate([
        'username' => 'required',
        'password' => 'required',
    ]);

    if (
        $request->username === 'admin' &&
        $request->password === 'admin123'
    ) {

        session([
            'login' => true,
            'username' => 'admin'
        ]);

        return redirect()->route('dashboard');
    }

    return back()->with(
        'error',
        'Username atau Password salah!'
    );
});


/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    if (!session('login')) {
        return redirect()->route('login');
    }

    return view('admin.dashboard');

})->name('dashboard');


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::get('/logout', function () {

    session()->flush();

    return redirect()->route('landing');

})->name('logout');