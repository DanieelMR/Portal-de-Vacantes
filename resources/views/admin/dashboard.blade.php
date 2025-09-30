<x-app-layout>
    <!-- Tarjetas de Estadísticas -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-lg shadow-md flex items-center justify-between">
            <div>
                <p class="text-3xl font-bold text-yellow-500">{{ $stats['pendientes'] }}</p>
                <p class="text-sm text-gray-600">Vacantes Pendientes</p>
            </div>
            <i class="fa-solid fa-clock text-4xl text-yellow-300"></i>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md flex items-center justify-between">
            <div>
                <p class="text-3xl font-bold text-green-500">{{ $stats['publicadas'] }}</p>
                <p class="text-sm text-gray-600">Vacantes Publicadas</p>
            </div>
            <i class="fa-solid fa-check-circle text-4xl text-green-300"></i>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md flex items-center justify-between">
            <div>
                <p class="text-3xl font-bold text-blue-500">{{ $stats['postulaciones'] }}</p>
                <p class="text-sm text-gray-600">Postulaciones</p>
            </div>
            <i class="fa-solid fa-users text-4xl text-blue-300"></i>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md flex items-center justify-between">
            <div>
                <p class="text-3xl font-bold text-purple-500">{{ $stats['empresas'] }}</p>
                <p class="text-sm text-gray-600">Empresas</p>
            </div>
            <i class="fa-solid fa-building text-4xl text-purple-300"></i>
        </div>
    </div>

    <!-- Panel de Gestión con Pestañas -->
    <div class="bg-white rounded-lg shadow-md">
        <!-- Navegación por pestañas -->
        <div class="border-b border-gray-200">
            <nav class="flex space-x-8 px-6" aria-label="Tabs">
                <button onclick="showTab('vacantes-pendientes')" id="tab-vacantes-pendientes" class="tab-button active py-4 px-1 border-b-2 border-blue-500 font-medium text-sm text-blue-600">
                    <i class="fa-solid fa-clock mr-2"></i>Gestionar Vacantes Pendientes
                </button>
                <button onclick="showTab('vacantes-publicadas')" id="tab-vacantes-publicadas" class="tab-button py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    <i class="fa-solid fa-check-circle mr-2"></i>Gestionar Vacantes Publicadas
                </button>
                <button onclick="showTab('postulaciones')" id="tab-postulaciones" class="tab-button py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    <i class="fa-solid fa-users mr-2"></i>Ver Postulaciones
                </button>
                @if(auth()->user()->isAdmin())
                <button onclick="showTab('usuarios')" id="tab-usuarios" class="tab-button py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    <i class="fa-solid fa-user-shield mr-2"></i>Gestionar Usuarios
                </button>
                @endif
            </nav>
        </div>

        <!-- Contenido de las pestañas -->
        <div class="p-6">
            <!-- Vacantes Pendientes -->
            <div id="content-vacantes-pendientes" class="tab-content">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Vacantes Pendientes de Aprobación</h3>
                    <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded">{{ $vacantesPendientes->count() }} pendientes</span>
                </div>
                
                <div class="mb-4">
                    <input type="text" id="search-pendientes" placeholder="Buscar vacantes pendientes..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                @if($vacantesPendientes->count())
                    <div class="relative overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Empresa</th>
                                    <th scope="col" class="px-6 py-3">Título</th>
                                    <th scope="col" class="px-6 py-3">Tipo</th>
                                    <th scope="col" class="px-6 py-3">Estado</th>
                                    <th scope="col" class="px-6 py-3 text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="pendientes-table-body">
                                @foreach ($vacantesPendientes as $vacante)
                                    <tr class="bg-white border-b hover:bg-gray-50 pendiente-row" data-empresa="{{ strtolower($vacante->empresa_nombre) }}" data-titulo="{{ strtolower($vacante->titulo) }}" data-tipo="{{ strtolower(str_replace('_', ' ', $vacante->tipo)) }}">
                                        <td class="px-6 py-4">{{ $vacante->empresa_nombre }}</td>
                                        <td class="px-6 py-4 font-bold text-gray-900">{{ $vacante->titulo }}</td>
                                        <td class="px-6 py-4">{{ str_replace('_', ' ', $vacante->tipo) }}</td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                {{ $vacante->estado }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex justify-center gap-2">
                                                <form action="{{ route('admin.vacantes.aprobar', $vacante) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="px-3 py-1 bg-green-500 text-white text-xs font-bold rounded hover:bg-green-600 transition">Aprobar</button>
                                                </form>
                                                <form action="{{ route('admin.vacantes.rechazar', $vacante) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="px-3 py-1 bg-red-500 text-white text-xs font-bold rounded hover:bg-red-600 transition">Rechazar</button>
                                                </form>
                                                <a href="{{ route('admin.vacantes.show', $vacante) }}" class="px-3 py-1 bg-blue-500 text-white text-xs font-bold rounded hover:bg-blue-600 transition">Ver</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center text-gray-600">No hay vacantes pendientes de aprobación.</p>
                @endif
            </div>

            <!-- Vacantes Publicadas -->
            <div id="content-vacantes-publicadas" class="tab-content hidden">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Vacantes Publicadas</h3>
                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">{{ $vacantesPublicadas->count() }} publicadas</span>
                </div>
                
                <div class="mb-4">
                    <input type="text" id="search-publicadas" placeholder="Buscar vacantes publicadas..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                @if($vacantesPublicadas->count())
                    <div class="relative overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Empresa</th>
                                    <th scope="col" class="px-6 py-3">Título</th>
                                    <th scope="col" class="px-6 py-3">Tipo</th>
                                    <th scope="col" class="px-6 py-3">Estado</th>
                                    <th scope="col" class="px-6 py-3 text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="publicadas-table-body">
                                @foreach ($vacantesPublicadas as $vacante)
                                    <tr class="bg-white border-b hover:bg-gray-50 publicada-row" data-empresa="{{ strtolower($vacante->empresa_nombre) }}" data-titulo="{{ strtolower($vacante->titulo) }}" data-tipo="{{ strtolower(str_replace('_', ' ', $vacante->tipo)) }}">
                                        <td class="px-6 py-4">{{ $vacante->empresa_nombre }}</td>
                                        <td class="px-6 py-4 font-bold text-gray-900">{{ $vacante->titulo }}</td>
                                        <td class="px-6 py-4">{{ str_replace('_', ' ', $vacante->tipo) }}</td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                {{ $vacante->estado }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex justify-center gap-2">
                                                <form action="{{ route('admin.vacantes.cerrar', $vacante) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="px-3 py-1 bg-gray-500 text-white text-xs font-bold rounded hover:bg-gray-600 transition">Cerrar</button>
                                                </form>
                                                <a href="{{ route('admin.vacantes.show', $vacante) }}" class="px-3 py-1 bg-blue-500 text-white text-xs font-bold rounded hover:bg-blue-600 transition">Ver</a>
                                                <a href="{{ route('admin.vacantes.edit', $vacante) }}" class="px-3 py-1 bg-indigo-500 text-white text-xs font-bold rounded hover:bg-indigo-600 transition">Editar</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center text-gray-600">No hay vacantes publicadas.</p>
                @endif
            </div>

            <!-- Postulaciones -->
            <div id="content-postulaciones" class="tab-content hidden">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Postulaciones Recibidas</h3>
                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">{{ $postulaciones->count() }} postulaciones</span>
                </div>
                
                <div class="mb-4">
                    <input type="text" id="search-postulaciones" placeholder="Buscar postulaciones..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                @if($postulaciones->count())
                    <div class="relative overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Vacante</th>
                                    <th scope="col" class="px-6 py-3">Estudiante</th>
                                    <th scope="col" class="px-6 py-3">Matrícula</th>
                                    <th scope="col" class="px-6 py-3">Correo</th>
                                    <th scope="col" class="px-6 py-3">Fecha de Postulación</th>
                                </tr>
                            </thead>
                            <tbody id="postulaciones-table-body">
                                @foreach ($postulaciones as $postulacion)
                                    <tr class="bg-white border-b hover:bg-gray-50 postulacion-row" data-vacante="{{ strtolower($postulacion->vacante->titulo) }}" data-estudiante="{{ strtolower($postulacion->estudiante_nombre) }}" data-matricula="{{ strtolower($postulacion->estudiante_matricula) }}" data-correo="{{ strtolower($postulacion->estudiante_correo) }}">
                                        <td class="px-6 py-4 font-bold text-gray-900">{{ $postulacion->vacante->titulo }}</td>
                                        <td class="px-6 py-4">{{ $postulacion->estudiante_nombre }}</td>
                                        <td class="px-6 py-4">{{ $postulacion->estudiante_matricula }}</td>
                                        <td class="px-6 py-4">{{ $postulacion->estudiante_correo }}</td>
                                        <td class="px-6 py-4">{{ $postulacion->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center text-gray-600">No hay postulaciones registradas.</p>
                @endif
            </div>

            <!-- Gestión de Usuarios -->
            @if(auth()->user()->isAdmin())
            <div id="content-usuarios" class="tab-content hidden">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">Gestión de Usuarios</h3>
                    @if(auth()->user()->rol === 'ADMIN')
                        <a href="{{ route('admin.usuarios.create') }}" class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 transition">
                            <i class="fa-solid fa-plus mr-2"></i>Crear Editor
                        </a>
                    @endif
                </div>

                <!-- Estadísticas de usuarios -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="p-2 bg-blue-100 rounded-lg">
                                <i class="fa-solid fa-users text-blue-600"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-blue-600">Total Usuarios</p>
                                <p class="text-2xl font-bold text-blue-900">{{ $userStats['total_users'] }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-red-50 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="p-2 bg-red-100 rounded-lg">
                                <i class="fa-solid fa-user-shield text-red-600"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-red-600">Administradores</p>
                                <p class="text-2xl font-bold text-red-900">{{ $userStats['admins'] }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="p-2 bg-green-100 rounded-lg">
                                <i class="fa-solid fa-graduation-cap text-green-600"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-green-600">Estudiantes</p>
                                <p class="text-2xl font-bold text-green-900">{{ $userStats['students'] }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="p-2 bg-purple-100 rounded-lg">
                                <i class="fa-solid fa-building text-purple-600"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-purple-600">Empresas</p>
                                <p class="text-2xl font-bold text-purple-900">{{ $userStats['companies'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabs para diferentes tipos de usuarios -->
                <div class="border-b border-gray-200 mb-6">
                    <nav class="-mb-px flex space-x-8">
                        <button onclick="showUserTab('admins')" id="user-tab-admins" class="user-tab-button active py-2 px-1 border-b-2 font-medium text-sm text-blue-600 border-blue-500">
                            Administradores ({{ $admins->count() }})
                        </button>
                        <button onclick="showUserTab('alumnos')" id="user-tab-alumnos" class="user-tab-button py-2 px-1 border-b-2 font-medium text-sm text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300">
                            Estudiantes ({{ $alumnos->count() }})
                        </button>
                        <button onclick="showUserTab('empresas')" id="user-tab-empresas" class="user-tab-button py-2 px-1 border-b-2 font-medium text-sm text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300">
                            Empresas ({{ $empresas->count() }})
                        </button>
                    </nav>
                </div>

                <!-- Contenido de Administradores -->
                <div id="user-content-admins" class="user-tab-content">
                    <div class="mb-4">
                        <input type="text" id="search-admins" placeholder="Buscar administradores..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    @if($admins->count())
                        <div class="relative overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">Nombre</th>
                                        <th scope="col" class="px-6 py-3">Email</th>
                                        <th scope="col" class="px-6 py-3">Rol</th>
                                        <th scope="col" class="px-6 py-3">Registro</th>
                                        <th scope="col" class="px-6 py-3 text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="admins-table-body">
                                    @foreach ($admins as $admin)
                                        <tr class="bg-white border-b hover:bg-gray-50 admin-row" data-name="{{ strtolower($admin->name) }}" data-email="{{ strtolower($admin->email) }}">
                                            <td class="px-6 py-4 font-bold text-gray-900">{{ $admin->name }}</td>
                                            <td class="px-6 py-4">{{ $admin->email }}</td>
                                            <td class="px-6 py-4">
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                                    {{ $admin->rol === 'ADMIN' ? 'Administrador' : 'Editor' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4">{{ $admin->created_at->format('d/m/Y') }}</td>
                                            <td class="px-6 py-4 text-center">
                                                <div class="flex justify-center gap-2">
                                                    <a href="{{ route('admin.usuarios.edit', $admin) }}" class="px-3 py-1 bg-blue-500 text-white text-xs font-bold rounded hover:bg-blue-600 transition">Editar</a>
                                                    @if(auth()->user()->rol === 'ADMIN' && $admin->rol === 'EDITOR')
                                                        <form action="{{ route('admin.usuarios.destroy', $admin) }}" method="POST" class="inline" onsubmit="return confirm('¿Estás seguro de eliminar este editor?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="px-3 py-1 bg-red-500 text-white text-xs font-bold rounded hover:bg-red-600 transition">Eliminar</button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-center text-gray-600">No hay administradores registrados.</p>
                    @endif
                </div>

                <!-- Contenido de Estudiantes -->
                <div id="user-content-alumnos" class="user-tab-content hidden">
                    <div class="mb-4">
                        <input type="text" id="search-alumnos" placeholder="Buscar estudiantes..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    @if($alumnos->count())
                        <div class="relative overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">Nombre</th>
                                        <th scope="col" class="px-6 py-3">Email</th>
                                        <th scope="col" class="px-6 py-3">Rol</th>
                                        <th scope="col" class="px-6 py-3">Registro</th>
                                        <th scope="col" class="px-6 py-3 text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="alumnos-table-body">
                                    @foreach ($alumnos as $alumno)
                                        <tr class="bg-white border-b hover:bg-gray-50 alumno-row" data-name="{{ strtolower($alumno->name) }}" data-email="{{ strtolower($alumno->email) }}">
                                            <td class="px-6 py-4 font-bold text-gray-900">{{ $alumno->name }}</td>
                                            <td class="px-6 py-4">{{ $alumno->email }}</td>
                                            <td class="px-6 py-4">
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                    Estudiante
                                                </span>
                                            </td>
                                            <td class="px-6 py-4">{{ $alumno->created_at->format('d/m/Y') }}</td>
                                            <td class="px-6 py-4 text-center">
                                                <div class="flex justify-center gap-2">
                                                    <a href="{{ route('admin.usuarios.edit', $alumno) }}" class="px-3 py-1 bg-blue-500 text-white text-xs font-bold rounded hover:bg-blue-600 transition">Editar</a>
                                                    @if(auth()->user()->rol === 'ADMIN')
                                                        <form action="{{ route('admin.usuarios.destroy', $alumno) }}" method="POST" class="inline" onsubmit="return confirm('¿Estás seguro de eliminar este estudiante?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="px-3 py-1 bg-red-500 text-white text-xs font-bold rounded hover:bg-red-600 transition">Eliminar</button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-center text-gray-600">No hay estudiantes registrados.</p>
                    @endif
                </div>

                <!-- Contenido de Empresas -->
                <div id="user-content-empresas" class="user-tab-content hidden">
                    <div class="mb-4">
                        <input type="text" id="search-empresas" placeholder="Buscar empresas..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    @if($empresas->count())
                        <div class="relative overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">Nombre</th>
                                        <th scope="col" class="px-6 py-3">Email</th>
                                        <th scope="col" class="px-6 py-3">Rol</th>
                                        <th scope="col" class="px-6 py-3">Registro</th>
                                        <th scope="col" class="px-6 py-3 text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="empresas-table-body">
                                    @foreach ($empresas as $empresa)
                                        <tr class="bg-white border-b hover:bg-gray-50 empresa-row" data-name="{{ strtolower($empresa->name) }}" data-email="{{ strtolower($empresa->email) }}">
                                            <td class="px-6 py-4 font-bold text-gray-900">{{ $empresa->name }}</td>
                                            <td class="px-6 py-4">{{ $empresa->email }}</td>
                                            <td class="px-6 py-4">
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                                    Empresa
                                                </span>
                                            </td>
                                            <td class="px-6 py-4">{{ $empresa->created_at->format('d/m/Y') }}</td>
                                            <td class="px-6 py-4 text-center">
                                                <div class="flex justify-center gap-2">
                                                    <a href="{{ route('admin.usuarios.edit', $empresa) }}" class="px-3 py-1 bg-blue-500 text-white text-xs font-bold rounded hover:bg-blue-600 transition">Editar</a>
                                                    @if(auth()->user()->rol === 'ADMIN')
                                                        <form action="{{ route('admin.usuarios.destroy', $empresa) }}" method="POST" class="inline" onsubmit="return confirm('¿Estás seguro de eliminar esta empresa?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="px-3 py-1 bg-red-500 text-white text-xs font-bold rounded hover:bg-red-600 transition">Eliminar</button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-center text-gray-600">No hay empresas registradas.</p>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Ocultar todos los contenidos
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.add('hidden');
            });
            
            // Remover clase activa de todos los botones
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('active', 'text-blue-600', 'border-blue-500');
                button.classList.add('text-gray-500', 'border-transparent');
            });
            
            // Mostrar contenido seleccionado
            document.getElementById('content-' + tabName).classList.remove('hidden');
            
            // Activar botón seleccionado
            const activeButton = document.getElementById('tab-' + tabName);
            activeButton.classList.add('active', 'text-blue-600', 'border-blue-500');
            activeButton.classList.remove('text-gray-500', 'border-transparent');
            
            // Cargar contenido según la pestaña
            loadTabContent(tabName);
        }

        function showUserTab(tabName) {
            // Ocultar todos los contenidos de usuarios
            document.querySelectorAll('.user-tab-content').forEach(content => {
                content.classList.add('hidden');
            });
            
            // Remover clase activa de todos los botones de usuarios
            document.querySelectorAll('.user-tab-button').forEach(button => {
                button.classList.remove('active', 'text-blue-600', 'border-blue-500');
                button.classList.add('text-gray-500', 'border-transparent');
            });
            
            // Mostrar contenido seleccionado
            document.getElementById('user-content-' + tabName).classList.remove('hidden');
            
            // Activar botón seleccionado
            const activeButton = document.getElementById('user-tab-' + tabName);
            activeButton.classList.add('active', 'text-blue-600', 'border-blue-500');
            activeButton.classList.remove('text-gray-500', 'border-transparent');
        }

        // Funciones de búsqueda
        function setupSearch(inputId, rowClass) {
            document.getElementById(inputId).addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = document.querySelectorAll('.' + rowClass);
                
                rows.forEach(row => {
                    const name = row.getAttribute('data-name');
                    const email = row.getAttribute('data-email');
                    
                    if (name.includes(searchTerm) || email.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }

        function setupVacanteSearch(inputId, rowClass) {
            document.getElementById(inputId).addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = document.querySelectorAll('.' + rowClass);
                
                rows.forEach(row => {
                    const empresa = row.getAttribute('data-empresa');
                    const titulo = row.getAttribute('data-titulo');
                    const tipo = row.getAttribute('data-tipo');
                    
                    if (empresa.includes(searchTerm) || titulo.includes(searchTerm) || tipo.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }

        function setupPostulacionSearch(inputId, rowClass) {
            document.getElementById(inputId).addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = document.querySelectorAll('.' + rowClass);
                
                rows.forEach(row => {
                    const vacante = row.getAttribute('data-vacante');
                    const estudiante = row.getAttribute('data-estudiante');
                    const matricula = row.getAttribute('data-matricula');
                    const correo = row.getAttribute('data-correo');
                    
                    if (vacante.includes(searchTerm) || estudiante.includes(searchTerm) || 
                        matricula.includes(searchTerm) || correo.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }
        
        function loadTabContent(tabName) {
            // No cargar contenido via AJAX, el contenido ya está renderizado en el servidor
        }
        
        // Cargar contenido inicial
        document.addEventListener('DOMContentLoaded', function() {
            loadTabContent('vacantes-pendientes');
            
            // Configurar búsquedas
            setupSearch('search-admins', 'admin-row');
            setupSearch('search-alumnos', 'alumno-row');
            setupSearch('search-empresas', 'empresa-row');
            setupVacanteSearch('search-pendientes', 'pendiente-row');
            setupVacanteSearch('search-publicadas', 'publicada-row');
            setupPostulacionSearch('search-postulaciones', 'postulacion-row');
        });
    </script>
</x-app-layout>
