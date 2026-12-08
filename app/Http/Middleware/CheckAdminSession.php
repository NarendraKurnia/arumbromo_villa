<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('id_admin')) {
            return redirect()->route('adminarum.login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        return $next($request);
    }
}