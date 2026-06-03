<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PeminjamMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if(auth()->user()->role != 'peminjam'){
            abort(403);
        }

        return $next($request);
    }
}