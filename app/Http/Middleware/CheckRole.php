<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        // Si el usuario no está autenticado, redirigir al login
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // Convertir la cadena de roles en un array y limpiar espacios
        $allowedRoles = array_map('trim', explode(',', $roles));
        
        // Verificar si el rol del usuario está en la lista de roles permitidos
        if (! in_array($request->user()->rol, $allowedRoles)) {
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acceso no autorizado.',
                    'redirect_url' => route('login')
                ], 403);
            }
            
            // Redirección según el rol del usuario
            return $this->redirectBasedOnRole($request->user()->rol);
        }

        return $next($request);
    }

    /**
     * Redireccionar según el rol del usuario cuando no tiene permisos
     */
    private function redirectBasedOnRole(string $userRole): Response
    {
        switch ($userRole) {
            case User::ROLE_ADMIN:
                return redirect()->route('admin.dashboard')
                    ->with('error', 'No tienes permisos para acceder a esa sección.');
                    
            case User::ROLE_EMPRESA:
                return redirect()->route('vacantes.index')
                    ->with('error', 'No tienes permisos para acceder a esa sección.');
                    
            case User::ROLE_ALUMNO:
                return redirect()->route('vacantes.index')
                    ->with('error', 'No tienes permisos para acceder a esa sección.');
                    
            default:
                return redirect()->route('vacantes.index')
                    ->with('error', 'No tienes permisos para acceder a esa sección.');
        }
    }
}
