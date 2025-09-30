<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AdminUserController extends Controller
{
    public function index(): View
    {
        $admins = User::where('rol', 'ADMIN')->latest()->get();
        $alumnos = User::where('rol', 'ALUMNO')->latest()->paginate(15, ['*'], 'alumnos_page');
        $empresas = User::where('rol', 'EMPRESA')->latest()->paginate(15, ['*'], 'empresas_page');
        
        $stats = [
            'total_users' => User::count(),
            'admins_count' => $admins->count(),
            'alumnos_count' => User::where('rol', 'ALUMNO')->count(),
            'empresas_count' => User::where('rol', 'EMPRESA')->count(),
        ];
        
        return view('admin.usuarios.index', [
            'admins' => $admins,
            'alumnos' => $alumnos,
            'empresas' => $empresas,
            'stats' => $stats
        ]);
    }

    public function create(): View
    {
        return view('admin.usuarios.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 
                'string', 
                'lowercase', 
                'email', 
                'max:255', 
                'unique:'.User::class,
                'regex:/^[a-zA-Z]+@cuautla\.tecnm\.mx$/'
            ],
            'password' => ['required', 'confirmed', 'min:6'],
        ], [
            'email.regex' => 'El email debe ser del tecnológico sin números al inicio (ej: servicios@cuautla.tecnm.mx)',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'rol' => 'EDITOR',
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Editor creado correctamente.');
    }

    public function edit(User $usuario): View
    {
        return view('admin.usuarios.edit', ['user' => $usuario]);
    }

    public function update(Request $request, User $usuario): RedirectResponse
    {
        $currentUser = auth()->user();
        $isAdmin = $currentUser->rol === 'ADMIN';
        $isEditingOwnProfile = $currentUser->id === $usuario->id;
        
        // Validaciones base
        $rules = [
            'name' => ['required', 'string', 'max:255'],
        ];
        
        $messages = [
            'name.required' => 'El nombre es obligatorio',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres',
            'password.confirmed' => 'Las contraseñas no coinciden',
        ];
        
        // Solo admin puede cambiar roles
        if ($isAdmin && $request->has('rol')) {
            $rules['rol'] = ['required', 'in:ADMIN,EDITOR,ALUMNO,EMPRESA'];
            $messages['rol.required'] = 'El rol es obligatorio';
            $messages['rol.in'] = 'El rol seleccionado no es válido';
        }
        
        // Solo admin puede cambiar contraseñas de otros usuarios
        // Cualquier usuario puede cambiar su propia contraseña
        if ($request->filled('password')) {
            if ($isAdmin || $isEditingOwnProfile) {
                $rules['password'] = ['nullable', 'confirmed', 'min:6'];
            } else {
                return back()->withErrors(['password' => 'No tienes permisos para cambiar contraseñas de otros usuarios']);
            }
        }
        
        $request->validate($rules, $messages);
        
        // Actualizar datos básicos
        $updateData = [
            'name' => $request->name,
        ];
        
        // Solo admin puede cambiar roles
        if ($isAdmin && $request->has('rol')) {
            $updateData['rol'] = $request->rol;
        }
        
        $usuario->update($updateData);
        
        // Actualizar contraseña si se proporcionó
        if ($request->filled('password') && ($isAdmin || $isEditingOwnProfile)) {
            $usuario->update(['password' => Hash::make($request->password)]);
        }
        
        return redirect()->route('admin.dashboard')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $usuario): RedirectResponse
    {
        $currentUser = auth()->user();
        
        // Solo admin puede eliminar usuarios
        if ($currentUser->rol !== 'ADMIN') {
            return back()->with('error', 'No tienes permisos para eliminar usuarios.');
        }
        
        // No puede eliminarse a sí mismo
        if ($usuario->id === $currentUser->id) {
            return back()->with('error', 'No puedes eliminar tu propio usuario.');
        }
        
        // No puede eliminar otros admins
        if ($usuario->rol === 'ADMIN') {
            return back()->with('error', 'No puedes eliminar otros administradores.');
        }
        
        $usuario->delete();
        
        return redirect()->route('admin.dashboard')->with('success', 'Usuario eliminado correctamente.');
    }
}
