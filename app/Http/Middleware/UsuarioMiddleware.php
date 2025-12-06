<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;


class UsuarioMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
 public function handle(Request $request, Closure $next): Response
{
    // 1. Si NO hay sesión → login
    if (!Auth::check()) {
        return redirect()->route('login')->with('error', 'Debes iniciar sesión.');
    }

    // 2. Si está logueado pero NO es admin → fuera
    if (Auth::user()->role !== 'admin') {
        return redirect()->route('products.index')->with('error', 'No tienes permisos para acceder a esta página.');
    }

    // Si pasa ambas validaciones → deja seguir
    return $next($request);
}
}   