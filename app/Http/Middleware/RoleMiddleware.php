<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Parameter ...$roles memungkinkan kita mengecek lebih dari satu role sekaligus.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route("login");
        }

        // 2. Cocokkan role user saat ini dengan role yang diizinkan di route
        if (!in_array(Auth::user()->role, $roles)) {
            // Jika tidak cocok, tampilkan halaman 403 Forbidden
            abort(
                403,
                "Akses Ditolak. Anda tidak memiliki otorisasi untuk mengakses halaman ini.",
            );
        }

        return $next($request);
    }
}
