<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsAdmin
{
    /**
     * Hanya admin yang boleh akses route yang dilindungi.
     * Pengguna lain (petugas, mobile_user) akan di-redirect ke dashboard.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->user()?->isAdmin()) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Akses ditolak. Hanya admin yang dapat mengakses Manajemen User.');
        }

        return $next($request);
    }
}
