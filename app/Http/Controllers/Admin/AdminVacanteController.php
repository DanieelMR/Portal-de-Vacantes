<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateVacanteRequest;
use App\Models\Vacante;
use Illuminate\View\View;

class AdminVacanteController extends Controller
{
    public function pendientes(): View
    {
        $vacantes = Vacante::where('estado', 'pendiente')->latest()->paginate(10);
        return view('admin.vacantes.index', ['vacantes' => $vacantes, 'estado' => 'Pendientes']);
    }

    public function publicadas(): View
    {
        $vacantes = Vacante::where('estado', 'publicada')->latest()->paginate(10);
        return view('admin.vacantes.index', ['vacantes' => $vacantes, 'estado' => 'Publicadas']);
    }

    public function aprobar(Vacante $vacante)
    {
        $vacante->update(['estado' => 'publicada']);
        return back()->with('success', 'Vacante aprobada y publicada.');
    }

    public function rechazar(Vacante $vacante)
    {
        $vacante->update(['estado' => 'rechazada']);
        return back()->with('success', 'Vacante rechazada.');
    }

    public function cerrar(Vacante $vacante)
    {
        $vacante->update(['estado' => 'cerrada']);
        return back()->with('success', 'Vacante cerrada.');
    }

    public function show(Vacante $vacante): View
    {
        return view('admin.vacantes.show', ['vacante' => $vacante]);
    }

    public function edit(Vacante $vacante): View
    {
        return view('admin.vacantes.edit', ['vacante' => $vacante]);
    }

    public function update(UpdateVacanteRequest $request, Vacante $vacante)
    {
        $vacante->update($request->validated());
        return redirect()->route('admin.vacantes.show', $vacante)->with('success', 'Vacante actualizada correctamente.');
    }
}
