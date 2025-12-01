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
    
        if(!Auth::check() || Auth::user()->role !== 'admin'){
            return redirect()->route('products.index')->with('error', 'No tienes permisos para acceder a esta página.');
        }
    return $next($request); // dejar seguir

    }
}