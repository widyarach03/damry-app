<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Membatasi akses halaman khusus Admin.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Memeriksa apakah anggota mencoba mengakses halaman Admin
        if (Auth::guard('web')->check() &&
            !Auth::guard('admin')->check()) {

            abort(403, 'Akses ditolak. Halaman ini khusus Admin.');
        }

        // Memeriksa apakah Admin sudah login
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('login');
        }

        // Memeriksa hak akses Admin
        if (!Auth::guard('admin')->user()->isAdmin()) {
            abort(403, 'Akses ditolak. Halaman ini khusus Admin.');
        }

        // Menggunakan guard Admin
        Auth::shouldUse('admin');

        // Mengizinkan Admin mengakses halaman
        return $next($request);
    }
}