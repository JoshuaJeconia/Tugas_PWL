<?php

namespace App\Http\Middleware;

use Closure;

class AuthCheck
{
    public function handle($request, Closure $next)
    {
        // Jika belum login, tidak boleh akses
        if (!session()->has('user')) {
            return redirect('/login')->with('error', 'Anda harus login terlebih dahulu!');
        }

        return $next($request);
    }
}
