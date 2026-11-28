<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OperatorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan pengguna sudah login.
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Pastikan pengguna memiliki role OPERATOR.
        if (auth()->user()->role !== 'OPERATOR') {
            abort(403, 'Anda tidak memiliki akses ke halaman Operator.');
        }

        return $next($request);
    }
}
