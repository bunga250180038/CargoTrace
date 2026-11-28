<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan pengguna sudah login dan memiliki role ADMIN.
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (auth()->user()->role !== 'ADMIN') {
            abort(403, 'Anda tidak memiliki akses ke halaman Administrator.');
        }

        return $next($request);
    }
}
