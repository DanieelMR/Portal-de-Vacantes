<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Historial de Postulaciones
        </h2>
    </x-slot>

    <div class="bg-white p-8 rounded-lg shadow-md">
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
                    <tbody>
                        @foreach ($postulaciones as $postulacion)
                            <tr class="bg-white border-b hover:bg-gray-50">
                                <td class="px-6 py-4 font-bold text-gray-900">
                                    <a href="{{ route('admin.vacantes.show', $postulacion->vacante) }}" class="hover:text-itc-blue-dark transition">
                                        {{ $postulacion->vacante->titulo }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">{{ $postulacion->estudiante_nombre }}</td>
                                <td class="px-6 py-4">{{ $postulacion->estudiante_matricula }}</td>
                                <td class="px-6 py-4">{{ $postulacion->estudiante_correo }}</td>
                                <td class="px-6 py-4">{{ $postulacion->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-6">
                {{ $postulaciones->links() }}
            </div>
        @else
            <p class="text-center text-gray-600">No hay postulaciones registradas.</p>
        @endif
    </div>
</x-app-layout>
