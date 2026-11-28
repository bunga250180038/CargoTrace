<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan pengguna sudah login.
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Pastikan pengguna memiliki role CUSTOMER.
        if (auth()->user()->role !== 'CUSTOMER') {
            abort(403, 'Anda tidak memiliki akses ke halaman Customer.');
        }

        return $next($request);
    }
}
