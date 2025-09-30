<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Postulacion;
use Illuminate\View\View;

class AdminPostulacionController extends Controller
{
    public function index(): View
    {
        $postulaciones = Postulacion::with('vacante')->latest()->paginate(15);
        return view('admin.postulaciones.index', ['postulaciones' => $postulaciones]);
    }
}
