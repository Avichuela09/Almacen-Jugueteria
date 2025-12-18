<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SoloAdminVendedor
{
    public function handle(Request $request, Closure $next): Response
    {
        // Si es cliente, lo mandamos a la tienda
        if (auth()->check() && auth()->user()->role === 'cliente') {
            return redirect()->route('tienda.index');
        }

        return $next($request);
    }
}