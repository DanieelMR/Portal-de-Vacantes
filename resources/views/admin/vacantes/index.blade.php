<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestión de Vacantes: <span class="text-itc-blue-dark">{{ $estado }}</span>
        </h2>
    </x-slot>

    <div class="bg-white p-8 rounded-lg shadow-md">
        @if(session('success'))
            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-100" role="alert">
                <span class="font-medium">¡Éxito!</span> {{ session('success') }}
            </div>
        @endif

        @if($vacantes->count())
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
                    <tbody>
                        @foreach ($vacantes as $vacante)
                            <tr class="bg-white border-b hover:bg-gray-50">
                                <td class="px-6 py-4">{{ $vacante->empresa_nombre }}</td>
                                <td class="px-6 py-4 font-bold text-gray-900">{{ $vacante->titulo }}</td>
                                <td class="px-6 py-4">{{ str_replace('_', ' ', $vacante->tipo) }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                        @switch($vacante->estado)
                                            @case('publicada') bg-green-100 text-green-800 @break
                                            @case('pendiente') bg-yellow-100 text-yellow-800 @break
                                            @case('rechazada') bg-red-100 text-red-800 @break
                                            @case('cerrada') bg-gray-100 text-gray-800 @break
                                        @endswitch">
                                        {{ $vacante->estado }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center flex justify-center gap-2">
                                    @if($vacante->estado == 'pendiente')
                                        <form action="{{ route('admin.vacantes.aprobar', $vacante) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 bg-green-500 text-white text-xs font-bold rounded hover:bg-green-600 transition">Aprobar</button>
                                        </form>
                                        <form action="{{ route('admin.vacantes.rechazar', $vacante) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 bg-red-500 text-white text-xs font-bold rounded hover:bg-red-600 transition">Rechazar</button>
                                        </form>
                                    @elseif($vacante->estado == 'publicada')
                                         <form action="{{ route('admin.vacantes.cerrar', $vacante) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 bg-gray-500 text-white text-xs font-bold rounded hover:bg-gray-600 transition">Cerrar</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('admin.vacantes.show', $vacante) }}" class="px-3 py-1 bg-blue-500 text-white text-xs font-bold rounded hover:bg-blue-600 transition">Ver</a>
                                    <a href="{{ route('admin.vacantes.edit', $vacante) }}" class="px-3 py-1 bg-indigo-500 text-white text-xs font-bold rounded hover:bg-indigo-600 transition">Editar</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-6">
                {{ $vacantes->links() }}
            </div>
        @else
            <p class="text-center text-gray-600">No hay vacantes con el estado "{{ $estado }}".</p>
        @endif
    </div>
</x-app-layout>
