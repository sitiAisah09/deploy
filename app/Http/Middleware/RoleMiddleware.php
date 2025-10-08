<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        // Periksa apakah role pengguna sesuai
        if (Auth::user()->role != $role) {
            return redirect('/'); // Redirect ke halaman utama jika tidak sesuai role
        }

        return $next($request);
    }
}
