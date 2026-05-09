<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Revisamos si el usuario está logueado y si su rol es 'admin'
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request); // Déjalo pasar
        }

        // Si no es admin, lo mandamos al dashboard de cliente con un mensaje
        return redirect('/dashboard')->with('error', 'No tienes permisos de administrador.');
    }
}