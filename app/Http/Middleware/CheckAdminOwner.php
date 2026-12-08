<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('id_admin')) {
            return redirect()->route('adminarum.login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        if (session('role_admin') !== 'owner') {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}