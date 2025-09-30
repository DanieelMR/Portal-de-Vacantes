<x-public-layout>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Columna Principal: Listado de Vacantes -->
        <div class="lg:col-span-2">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Vacantes Disponibles</h2>

            <div class="space-y-6">
                @forelse ($vacantes as $vacante)
                    <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-itc-blue-accent flex flex-col sm:flex-row justify-between items-start sm:items-center">
                        <div class="flex-grow">
                            <div>
                                <span class="text-xs font-semibold text-white bg-itc-blue-dark px-2 py-1 rounded-full">{{ str_replace('_', ' ', $vacante->tipo) }}</span>
                                @if($vacante->remuneracion_texto)
                                    <span class="text-xs font-semibold text-white bg-green-500 px-2 py-1 rounded-full ml-2">Con Beca</span>
                                @endif
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mt-3 hover:text-itc-blue-dark transition">
                                <a href="{{ route('vacantes.show', $vacante) }}">{{ $vacante->titulo }}</a>
                            </h3>
                            <p class="text-sm text-gray-600 mt-1"><i class="fa-solid fa-building mr-1"></i>{{ $vacante->empresa_nombre }}</p>
                            <p class="text-xs text-gray-500 mt-2">{{ $vacante->descripcion_corta }}</p>
                            <div class="flex flex-wrap gap-2 mt-3">
                                @foreach($vacante->carreras as $carrera)
                                    <span class="text-xs bg-gray-200 text-gray-700 px-2 py-1 rounded">{{ $carrera->siglas }}</span>
                                @endforeach
                            </div>
                            <p class="text-xs text-gray-500 mt-3"><i class="fa-solid fa-clock mr-1"></i>Publicada hace {{ $vacante->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="mt-4 sm:mt-0 sm:ml-6 flex-shrink-0 flex flex-col items-center space-y-2">
                            <span class="text-sm font-bold text-itc-blue-dark">{{ $vacante->postulaciones->count() }} postulaciones</span>
                            @auth
                                @if(auth()->user()->isAlumno())
                                    <a href="{{ route('vacantes.show', $vacante) }}" class="w-full sm:w-auto text-center px-4 py-2 bg-itc-blue-accent text-white text-sm font-semibold rounded-md hover:bg-itc-blue-dark transition">
                                        <i class="fa-solid fa-paper-plane mr-1"></i>Postularme
                                    </a>
                                @else
                                    <a href="{{ route('vacantes.show', $vacante) }}" class="w-full sm:w-auto text-center px-4 py-2 bg-gray-500 text-white text-sm font-semibold rounded-md hover:bg-gray-600 transition">
                                        <i class="fa-solid fa-eye mr-1"></i>Ver Detalles
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('vacantes.show', $vacante) }}" class="w-full sm:w-auto text-center px-4 py-2 bg-itc-blue-accent text-white text-sm font-semibold rounded-md hover:bg-itc-blue-dark transition">
                                    <i class="fa-solid fa-eye mr-1"></i>Ver Detalles
                                </a>
                            @endauth
                        </div>
                    </div>
                @empty
                    <div class="bg-white p-6 rounded-lg shadow-md text-center">
                        <p class="text-gray-600">No hay vacantes disponibles que coincidan con tu búsqueda.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $vacantes->links() }}
            </div>
        </div>

        <!-- Barra Lateral -->
        <aside class="lg:col-span-1 space-y-6">
            <!-- Card de Estadísticas -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4">Estadísticas</h3>
                <div class="flex justify-around text-center">
                    <div>
                        <p class="text-3xl font-bold text-itc-blue-dark">{{ $stats['vacantesActivas'] }}</p>
                        <p class="text-sm text-gray-600">Vacantes Activas</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-itc-blue-dark">{{ $stats['postulaciones'] }}</p>
                        <p class="text-sm text-gray-600">Postulaciones</p>
                    </div>
                </div>
            </div>

            <!-- Card de Filtros -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4">Filtros</h3>
                <form action="{{ route('vacantes.index') }}" method="GET">
                    <div class="space-y-4">
                        <div>
                            <label for="carrera" class="block text-sm font-medium text-gray-700">Carrera</label>
                            <select id="carrera" name="carrera" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-itc-blue-accent focus:border-itc-blue-accent sm:text-sm rounded-md">
                                <option value="">Todas las carreras</option>
                                @foreach ($carreras as $carrera)
                                    <option value="{{ $carrera->id }}" {{ ($filters['carrera'] ?? '') == $carrera->id ? 'selected' : '' }}>
                                        {{ $carrera->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="tipo" class="block text-sm font-medium text-gray-700">Tipo</label>
                            <select id="tipo" name="tipo" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-itc-blue-accent focus:border-itc-blue-accent sm:text-sm rounded-md">
                                <option value="">Todos los tipos</option>
                                @foreach ($tipos as $tipo)
                                    <option value="{{ $tipo }}" {{ ($filters['tipo'] ?? '') == $tipo ? 'selected' : '' }}>
                                        {{ str_replace('_', ' ', $tipo) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <button type="submit" class="w-full px-4 py-2 bg-itc-blue-dark text-white font-semibold rounded-md hover:bg-itc-blue-accent transition">Buscar</button>
                        </div>
                    </div>
                </form>
            </div>
        </aside>
    </div>
</x-public-layout>
