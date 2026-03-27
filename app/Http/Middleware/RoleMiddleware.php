<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        if (Auth::user()->role !== $role) {
            // Jika bukan role yang diizinkan (misal admin mencoba akses halaman prediksi)
            // Redirect ke halaman dashboard atau lempar 403
            return redirect('dashboard')->with('error', 'Akses ditolak. Anda tidak memiliki izin untuk melihat halaman ini.');
        }

        return $next($request);
    }
}
