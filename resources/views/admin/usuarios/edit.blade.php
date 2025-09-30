<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editando Usuario: <span class="text-itc-blue-dark">{{ $user->name }}</span>
        </h2>
    </x-slot>

    <div class="bg-white p-8 rounded-lg shadow-md max-w-2xl mx-auto">
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg">
                <p class="font-bold">Por favor, corrige los siguientes errores:</p>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.usuarios.update', $user) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nombre</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-itc-blue-accent focus:border-itc-blue-accent">
                </div>
                
                <!-- Email no editable para admins/editores -->
                @if($user->rol === 'ADMIN' || $user->rol === 'EDITOR')
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" value="{{ $user->email }}" disabled class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                        <p class="text-xs text-gray-500 mt-1">El email no se puede modificar</p>
                    </div>
                    
                    <!-- Solo editores pueden cambiar a admin, admins no pueden cambiar su propio rol -->
                    @if($user->rol === 'EDITOR')
                        <div>
                            <label for="rol" class="block text-sm font-medium text-gray-700">Rol</label>
                            <select name="rol" id="rol" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-itc-blue-accent focus:border-itc-blue-accent">
                                <option value="EDITOR" @selected($user->rol == 'EDITOR')>Editor</option>
                                <option value="ADMIN" @selected($user->rol == 'ADMIN')>Administrador</option>
                            </select>
                        </div>
                    @else
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Rol</label>
                            <input type="text" value="Administrador" disabled class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                            <p class="text-xs text-gray-500 mt-1">No puedes cambiar tu propio rol de administrador</p>
                        </div>
                    @endif
                    
                    <div class="border-t pt-6">
                        @if(auth()->user()->rol === 'ADMIN' || auth()->user()->id === $user->id)
                        <!-- Password field - only admin can change others' passwords, anyone can change their own -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">Nueva Contraseña (opcional)</label>
                            <input type="password" name="password" id="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-itc-blue-accent focus:border-itc-blue-accent">
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmar Contraseña</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-itc-blue-accent focus:border-itc-blue-accent">
                        </div>
                        @endif
                    
                <!-- Estudiantes: solo nombre y posible cambio a editor -->
                @elseif($user->rol === 'ALUMNO')
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" value="{{ $user->email }}" disabled class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                        <p class="text-xs text-gray-500 mt-1">El email del estudiante no se puede modificar</p>
                    </div>
                    
                    @if(auth()->user()->rol === 'ADMIN')
                        <div>
                            <label for="rol" class="block text-sm font-medium text-gray-700">Rol</label>
                            <select name="rol" id="rol" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-itc-blue-accent focus:border-itc-blue-accent">
                                <option value="ALUMNO" {{ $user->rol === 'ALUMNO' ? 'selected' : '' }}>Estudiante</option>
                                <option value="EDITOR" {{ $user->rol === 'EDITOR' ? 'selected' : '' }}>Editor</option>
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Solo el administrador puede cambiar roles</p>
                        </div>
                    @else
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Rol</label>
                            <input type="text" value="{{ $user->rol === 'ALUMNO' ? 'Estudiante' : 'Editor' }}" disabled class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                            <p class="text-xs text-gray-500 mt-1">Solo el administrador puede cambiar roles</p>
                        </div>
                    @endif
                    
                <!-- Empresas: solo nombre, sin contraseña ni roles -->
                @elseif($user->rol === 'EMPRESA')
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" value="{{ $user->email }}" disabled class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                        <p class="text-xs text-gray-500 mt-1">El email de la empresa no se puede modificar</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Rol</label>
                        <input type="text" value="Empresa" disabled class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                        <p class="text-xs text-gray-500 mt-1">Las empresas mantienen su rol fijo</p>
                    </div>
                @endif
            </div>

            <div class="mt-8 pt-6 border-t flex justify-end gap-4">
                <a href="{{ route('admin.dashboard') }}" class="px-6 py-2 bg-gray-600 text-white font-semibold rounded-md hover:bg-gray-700 transition">Cancelar</a>
                <button type="submit" class="px-6 py-2 bg-itc-blue-dark text-white font-semibold rounded-md hover:bg-itc-blue-accent transition">
                    <i class="fa-solid fa-save mr-2"></i>Actualizar Usuario
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
