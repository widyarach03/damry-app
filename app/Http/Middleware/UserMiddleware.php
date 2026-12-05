<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    /**
     * Membatasi akses halaman khusus User.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Memeriksa apakah Admin mencoba mengakses halaman User
        if (Auth::guard('admin')->check() &&
            !Auth::guard('web')->check()) {

            abort(403, 'Akses ditolak. Halaman ini khusus User.');
        }

        // Memeriksa apakah User sudah login
        if (!Auth::guard('web')->check()) {
            return redirect()->route('login');
        }

        // Memeriksa hak akses User
        if (!Auth::guard('web')->user()->isUser()) {
            abort(403, 'Akses ditolak. Halaman ini khusus User.');
        }

        // Menggunakan guard User
        Auth::shouldUse('web');

        // Mengizinkan User mengakses halaman
        return $next($request);
    }
}