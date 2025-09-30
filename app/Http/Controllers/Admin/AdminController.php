<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Vacante;
use App\Models\Postulacion;
use App\Models\User;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function dashboard(): View
    {
        // Verificar que el usuario tenga permisos para acceder al panel
        if (!auth()->user()->isAdmin()) {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }

        // Obtener datos para las pestañas
        $vacantesPendientes = Vacante::where('estado', 'pendiente')->get();
        $vacantesPublicadas = Vacante::where('estado', 'publicada')->get();
        $postulaciones = Postulacion::with('vacante')->latest()->get();
        
        // Obtener usuarios para la gestión
        $admins = User::where('rol', 'ADMIN')->paginate(10, ['*'], 'admins_page');
        $alumnos = User::where('rol', 'ALUMNO')->paginate(10, ['*'], 'alumnos_page');
        $empresas = User::where('rol', 'EMPRESA')->paginate(10, ['*'], 'empresas_page');

        // Estadísticas para usuarios
        $userStats = [
            'total_users' => User::count(),
            'admins' => User::where('rol', 'ADMIN')->count(),
            'students' => User::where('rol', 'ALUMNO')->count(),
            'companies' => User::where('rol', 'EMPRESA')->count(),
        ];

        $stats = [
            'pendientes' => $vacantesPendientes->count(),
            'publicadas' => $vacantesPublicadas->count(),
            'postulaciones' => $postulaciones->count(),
            'empresas' => Vacante::select('empresa_nombre')->distinct()->count(),
        ];

        return view('admin.dashboard', compact(
            'vacantesPendientes', 
            'vacantesPublicadas', 
            'postulaciones',
            'admins',
            'alumnos', 
            'empresas',
            'userStats'
        ))->with([
            'stats' => $stats
        ]);
    }
}
