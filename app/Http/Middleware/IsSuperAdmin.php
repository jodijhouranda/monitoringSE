<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsSuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->is_super_admin) {
            return $next($request);
        }

        return redirect()->route('dashboard')->with('error', 'Akses ditolak! Halaman tersebut khusus untuk Super Admin.');
    }
}
