<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detalle de la Vacante
        </h2>
    </x-slot>

    <div class="bg-white p-8 rounded-lg shadow-md">
        <!-- Header de la vacante -->
        <div class="border-b pb-4 mb-6">
            <h1 class="text-3xl font-bold text-gray-900">{{ $vacante->titulo }}</h1>
            <p class="text-lg text-gray-600 mt-1"><i class="fa-solid fa-building mr-1"></i>{{ $vacante->empresa_nombre }}</p>
            <div class="mt-2">
                <span class="px-2 py-1 text-xs font-semibold rounded-full 
                    @switch($vacante->estado)
                        @case('publicada') bg-green-100 text-green-800 @break
                        @case('pendiente') bg-yellow-100 text-yellow-800 @break
                        @case('rechazada') bg-red-100 text-red-800 @break
                        @case('cerrada') bg-gray-100 text-gray-800 @break
                    @endswitch">
                    {{ $vacante->estado }}
                </span>
            </div>
        </div>

        <!-- Contenido -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Columna Principal -->
            <div class="md:col-span-2 space-y-6">
                <div class="prose max-w-none text-gray-700">
                    <p><strong>Descripción:</strong> {!! nl2br(e($vacante->descripcion)) !!}</p>
                    <p><strong>Habilidades:</strong> {!! nl2br(e($vacante->habilidades)) !!}</p>
                    <p><strong>Requisitos Académicos:</strong> {!! nl2br(e($vacante->requisitos_academicos)) !!}</p>
                    <p><strong>Beneficios Adicionales:</strong> {!! nl2br(e($vacante->beneficios_adicionales)) !!}</p>
                    <p><strong>Proceso de Selección:</strong> {!! nl2br(e($vacante->proceso_seleccion)) !!}</p>
                    <p><strong>Documentos Requeridos:</strong> {!! nl2br(e($vacante->documentos_requeridos)) !!}</p>
                </div>
            </div>

            <!-- Columna Lateral -->
            <div class="space-y-6">
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h3 class="font-semibold text-gray-800 border-b pb-2 mb-3">Detalles del Puesto</h3>
                    <div class="space-y-2 text-sm">
                        <p><strong>Tipo:</strong> {{ str_replace('_', ' ', $vacante->tipo) }}</p>
                        <p><strong>Modalidad:</strong> {{ $vacante->modalidad }}</p>
                        <p><strong>Duración:</strong> {{ $vacante->duracion }}</p>
                        <p><strong>Horario:</strong> {{ $vacante->horario }}</p>
                        <p><strong>Posiciones:</strong> {{ $vacante->numero_posiciones }}</p>
                        <p><strong>Remuneración:</strong> {{ $vacante->remuneracion_texto ?? 'No especificada' }}</p>
                    </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
