<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestión de Usuarios
        </h2>
    </x-slot>

    <div class="bg-white p-8 rounded-lg shadow-md">
        @if(session('success'))
            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-100" role="alert">
                <span class="font-medium">¡Éxito!</span> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-100" role="alert">
                <span class="font-medium">¡Error!</span> {{ session('error') }}
            </div>
        @endif

        <!-- Estadísticas -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white p-4 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <i class="fa-solid fa-users text-blue-600"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600">Total Usuarios</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $stats['total_users'] }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-red-100 rounded-lg">
                        <i class="fa-solid fa-user-shield text-red-600"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600">Administradores</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $stats['admins_count'] }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg">
                        <i class="fa-solid fa-graduation-cap text-green-600"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600">Alumnos</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $stats['alumnos_count'] }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="p-2 bg-purple-100 rounded-lg">
                        <i class="fa-solid fa-building text-purple-600"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600">Empresas</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $stats['empresas_count'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pestañas de Usuarios -->
        <div class="bg-white rounded-lg shadow">
            <div class="border-b border-gray-200">
                <nav class="flex space-x-8 px-6" aria-label="Tabs">
                    <button onclick="showUserTab('admins')" id="tab-admins" class="user-tab-button active py-4 px-1 border-b-2 border-red-500 font-medium text-sm text-red-600">
                        <i class="fa-solid fa-user-shield mr-2"></i>Administradores ({{ $stats['admins_count'] }})
                    </button>
                    <button onclick="showUserTab('alumnos')" id="tab-alumnos" class="user-tab-button py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300">
                        <i class="fa-solid fa-graduation-cap mr-2"></i>Alumnos ({{ $stats['alumnos_count'] }})
                    </button>
                    <button onclick="showUserTab('empresas')" id="tab-empresas" class="user-tab-button py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300">
                        <i class="fa-solid fa-building mr-2"></i>Empresas ({{ $stats['empresas_count'] }})
                    </button>
                </nav>
            </div>

            <div class="p-6">
                <!-- Administradores -->
                <div id="content-admins" class="user-tab-content">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Usuarios Administradores</h3>
                        <a href="{{ route('admin.usuarios.create') }}" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                            <i class="fa-solid fa-plus mr-2"></i>Crear Admin
                        </a>
                    </div>
                    
                    @if($admins->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registro</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($admins as $admin)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 h-8 w-8">
                                                        <div class="h-8 w-8 rounded-full bg-red-100 flex items-center justify-center">
                                                            <i class="fa-solid fa-user-shield text-red-600 text-sm"></i>
                                                        </div>
                                                    </div>
                                                    <div class="ml-3">
                                                        <div class="text-sm font-medium text-gray-900">{{ $admin->name }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $admin->email }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $admin->created_at->format('d/m/Y') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <a href="{{ route('admin.usuarios.edit', $admin) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Editar</a>
                                                @if($admin->id !== auth()->id())
                                                    <form action="{{ route('admin.usuarios.destroy', $admin) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('¿Estás seguro de eliminar este administrador?')">Eliminar</button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No hay administradores registrados.</p>
                    @endif
                </div>

                <!-- Alumnos -->
                <div id="content-alumnos" class="user-tab-content hidden">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Estudiantes Registrados</h3>
                        <span class="text-sm text-gray-500">{{ $stats['alumnos_count'] }} estudiantes</span>
                    </div>
                    
                    @if($alumnos->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email/Matrícula</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registro</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($alumnos as $alumno)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 h-8 w-8">
                                                        <div class="h-8 w-8 rounded-full bg-green-100 flex items-center justify-center">
                                                            <i class="fa-solid fa-graduation-cap text-green-600 text-sm"></i>
                                                        </div>
                                                    </div>
                                                    <div class="ml-3">
                                                        <div class="text-sm font-medium text-gray-900">{{ $alumno->name }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $alumno->email }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $alumno->created_at->format('d/m/Y') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <a href="{{ route('admin.usuarios.edit', $alumno) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Ver</a>
                                                <form action="{{ route('admin.usuarios.destroy', $alumno) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('¿Estás seguro de eliminar este estudiante?')">Eliminar</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            {{ $alumnos->links() }}
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No hay estudiantes registrados.</p>
                    @endif
                </div>

                <!-- Empresas -->
                <div id="content-empresas" class="user-tab-content hidden">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Empresas Registradas</h3>
                        <span class="text-sm text-gray-500">{{ $stats['empresas_count'] }} empresas</span>
                    </div>
                    
                    @if($empresas->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email Corporativo</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registro</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($empresas as $empresa)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 h-8 w-8">
                                                        <div class="h-8 w-8 rounded-full bg-purple-100 flex items-center justify-center">
                                                            <i class="fa-solid fa-building text-purple-600 text-sm"></i>
                                                        </div>
                                                    </div>
                                                    <div class="ml-3">
                                                        <div class="text-sm font-medium text-gray-900">{{ $empresa->name }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $empresa->email }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $empresa->created_at->format('d/m/Y') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <a href="{{ route('admin.usuarios.edit', $empresa) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Ver</a>
                                                <form action="{{ route('admin.usuarios.destroy', $empresa) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('¿Estás seguro de eliminar esta empresa?')">Eliminar</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            {{ $empresas->links() }}
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No hay empresas registradas.</p>
                    @endif
                </div>
            </div>
        </div>

    </div>
</x-app-layout>

<script>
    function showUserTab(tabName) {
        // Ocultar todos los contenidos
        document.querySelectorAll('.user-tab-content').forEach(content => {
            content.classList.add('hidden');
        });
        
        // Remover clase activa de todos los botones
        document.querySelectorAll('.user-tab-button').forEach(button => {
            button.classList.remove('active');
            button.classList.add('text-gray-500', 'border-transparent');
            button.classList.remove('text-red-600', 'border-red-500', 'text-green-600', 'border-green-500', 'text-purple-600', 'border-purple-500');
        });
        
        // Mostrar contenido seleccionado
        document.getElementById('content-' + tabName).classList.remove('hidden');
        
        // Activar botón seleccionado
        const activeButton = document.getElementById('tab-' + tabName);
        activeButton.classList.add('active');
        activeButton.classList.remove('text-gray-500', 'border-transparent');
        
        // Aplicar colores específicos por pestaña
        if (tabName === 'admins') {
            activeButton.classList.add('text-red-600', 'border-red-500');
        } else if (tabName === 'alumnos') {
            activeButton.classList.add('text-green-600', 'border-green-500');
        } else if (tabName === 'empresas') {
            activeButton.classList.add('text-purple-600', 'border-purple-500');
        }
    }
</script>
