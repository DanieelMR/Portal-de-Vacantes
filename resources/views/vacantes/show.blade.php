<x-public-layout>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Columna Principal: Detalles de la Vacante -->
        <div class="lg:col-span-2 bg-white p-8 rounded-lg shadow-md">
            <!-- Header de la vacante -->
            <div class="border-b pb-4 mb-6">
                <div>
                    <span class="text-xs font-semibold text-white bg-itc-blue-dark px-2 py-1 rounded-full">{{ str_replace('_', ' ', $vacante->tipo) }}</span>
                    @if($vacante->remuneracion_texto)
                        <span class="text-xs font-semibold text-white bg-green-500 px-2 py-1 rounded-full ml-2">Con Beca</span>
                    @endif
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mt-4">{{ $vacante->titulo }}</h1>
                <p class="text-lg text-gray-600 mt-1"><i class="fa-solid fa-building mr-1"></i>{{ $vacante->empresa_nombre }}</p>
                <p class="text-sm text-gray-500 mt-2"><i class="fa-solid fa-location-dot mr-1"></i>{{ $vacante->empresa_ubicacion }}</p>
            </div>

            <!-- Secciones de detalles -->
            <div class="space-y-8">
                <div>
                    <h2 class="text-xl font-bold text-itc-blue-dark mb-3">Descripción del Puesto</h2>
                    <div class="prose max-w-none text-gray-700">
                        {!! nl2br(e($vacante->descripcion)) !!}
                    </div>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-itc-blue-dark mb-3">Habilidades Requeridas</h2>
                    <div class="prose max-w-none text-gray-700">
                        {!! nl2br(e($vacante->habilidades)) !!}
                    </div>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-itc-blue-dark mb-3">Requisitos Académicos</h2>
                    <div class="prose max-w-none text-gray-700">
                        {!! nl2br(e($vacante->requisitos_academicos)) !!}
                    </div>
                </div>
            </div>
        </div>

        <!-- Barra Lateral -->
        <aside class="lg:col-span-1 space-y-6">
            @auth
                @if(auth()->user()->isAlumno())
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <a href="{{ route('vacantes.postulacion.form', $vacante) }}" class="w-full text-center px-6 py-3 bg-itc-red-accent text-white font-semibold rounded-md hover:bg-itc-blue-dark transition text-lg">
                            <i class="fa-solid fa-paper-plane mr-2"></i>Postularme Ahora
                        </a>
                    </div>
                @endif
            @else
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <a href="{{ route('login') }}" class="w-full text-center px-6 py-3 bg-itc-red-accent text-white font-semibold rounded-md hover:bg-itc-blue-dark transition text-lg">
                        <i class="fa-solid fa-right-to-bracket mr-2"></i>Iniciar Sesión para Postularse
                    </a>
                </div>
            @endauth
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4">Detalles Rápidos</h3>
                <div class="space-y-3 text-sm text-gray-700">
                    <p><strong>Modalidad:</strong><br>{{ $vacante->modalidad }}</p>
                    <p><strong>Horario:</strong><br>{{ $vacante->horario }}</p>
                    <p><strong>Duración:</strong><br>{{ $vacante->duracion }}</p>
                    <p><strong>Posiciones:</strong><br>{{ $vacante->numero_posiciones }}</p>
                    <p><strong>Proceso de Selección:</strong><br>{{ $vacante->proceso_seleccion }}</p>
                    <p><strong>Documentos Requeridos:</strong><br>{{ $vacante->documentos_requeridos }}</p>
                </div>
            </div>
        </aside>
    </div>
</x-public-layout>
