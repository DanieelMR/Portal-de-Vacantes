<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vacante;
use App\Models\Carrera;
use App\Models\Postulacion;
use Illuminate\View\View;
use App\Http\Requests\StoreVacanteRequest;
use Illuminate\Http\RedirectResponse;

class PublicController extends Controller
{
    public function index(Request $request): View
    {
        // Base query for published vacancies
        $query = Vacante::where('estado', 'publicada')->with('carreras')->withCount('postulaciones');

        // Apply filters if they exist
        if ($request->filled('carrera')) {
            $query->whereHas('carreras', function ($q) use ($request) {
                $q->where('carreras.id', $request->carrera);
            });
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        $vacantes = $query->latest()->paginate(10);

        // Data for filters and stats
        $carreras = Carrera::orderBy('nombre')->get();
        $tipos = Vacante::select('tipo')->distinct()->get()->pluck('tipo');
        $stats = [
            'vacantesActivas' => Vacante::where('estado', 'publicada')->count(),
            'postulaciones' => Postulacion::count(),
        ];

        return view('vacantes.index', [
            'vacantes' => $vacantes,
            'carreras' => $carreras,
            'tipos' => $tipos,
            'stats' => $stats,
            'filters' => $request->only(['carrera', 'tipo'])
        ]);
    }

    public function show(Vacante $vacante): View
    {
        // Abort if the vacancy is not published
        if ($vacante->estado !== 'publicada') {
            abort(404);
        }

        return view('vacantes.show', ['vacante' => $vacante]);
    }

    public function create(): View
    {
        $carreras = Carrera::orderBy('nombre')->get();
        $tipos = ['servicio_social' => 'Servicio Social', 'residencia' => 'Residencia', 'bolsa_de_trabajo' => 'Bolsa de Trabajo'];

        return view('vacantes.create', [
            'carreras' => $carreras,
            'tipos' => $tipos,
        ]);
    }

    public function store(StoreVacanteRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Separar las carreras del resto de los datos
        $carreras = $data['carreras'];
        unset($data['carreras']);

        // Añadir valores por defecto y estado pendiente
        $data['estado'] = 'pendiente';
        $data['modalidad'] = 'No especificado'; // O cualquier otro valor por defecto

        $vacante = Vacante::create($data);

        // Adjuntar las carreras a la vacante recién creada
        $vacante->carreras()->attach($carreras);

        return redirect()->route('vacantes.success');
    }

    public function success(): View
    {
        return view('vacantes.success');
    }

    public function showPostulacionForm(Vacante $vacante): View
    {
        return view('vacantes.postulacion-form', ['vacante' => $vacante]);
    }

    public function storePostulacion(Request $request, Vacante $vacante): RedirectResponse
    {
        $request->validate([
            'estudiante_nombre' => 'required|string|max:255',
            'estudiante_matricula' => 'required|string|max:255',
            'estudiante_correo' => 'required|email|max:255',
            'estudiante_semestre' => 'required|string|max:255',
        ]);

        $vacante->postulaciones()->create([
            'estudiante_nombre' => $request->estudiante_nombre,
            'estudiante_matricula' => $request->estudiante_matricula,
            'estudiante_correo' => $request->estudiante_correo,
            'estudiante_semestre' => $request->estudiante_semestre,
        ]);

        return redirect()->route('vacantes.postulacion.success');
    }

    public function postulacionSuccess(): View
    {
        return view('vacantes.postulacion-success');
    }
}
