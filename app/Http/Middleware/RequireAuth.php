<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Si el usuario no está autenticado, redirigir al login
        if (!auth()->check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Debes iniciar sesión para acceder al portal.',
                    'redirect_url' => route('login')
                ], 401);
            }
            
            return redirect()->route('login')
                ->with('message', 'Debes iniciar sesión para acceder al portal.');
        }

        return $next($request);
    }
}
