<x-public-layout>
    <div class="bg-white p-8 rounded-lg shadow-md max-w-3xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Postularse a: <span class="text-itc-blue-dark">{{ $vacante->titulo }}</span></h2>
        <p class="text-sm text-gray-600 mb-6">Completa tus datos para enviar tu aplicación. La empresa se pondrá en contacto si tu perfil es adecuado.</p>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                <p class="font-bold">Por favor, corrige los siguientes errores:</p>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('vacantes.postulacion.store', $vacante) }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="estudiante_nombre" class="block text-sm font-medium text-gray-700">Nombre Completo <span class="text-red-500">*</span></label>
                    <input type="text" name="estudiante_nombre" id="estudiante_nombre" value="{{ old('estudiante_nombre', auth()->user()->name) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-itc-blue-accent focus:border-itc-blue-accent">
                </div>
                <div>
                    <label for="estudiante_matricula" class="block text-sm font-medium text-gray-700">Matrícula <span class="text-red-500">*</span></label>
                    <input type="text" name="estudiante_matricula" id="estudiante_matricula" value="{{ old('estudiante_matricula', auth()->user()->isAlumno() ? explode('@', auth()->user()->email)[0] : '') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-itc-blue-accent focus:border-itc-blue-accent">
                </div>
                <div>
                    <label for="estudiante_semestre" class="block text-sm font-medium text-gray-700">Semestre <span class="text-red-500">*</span></label>
                    <input type="text" name="estudiante_semestre" id="estudiante_semestre" value="{{ old('estudiante_semestre') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-itc-blue-accent focus:border-itc-blue-accent" placeholder="Ej: 8vo semestre">
                </div>
                <div class="md:col-span-2">
                    <label for="estudiante_correo" class="block text-sm font-medium text-gray-700">Correo Electrónico <span class="text-red-500">*</span></label>
                    <input type="email" name="estudiante_correo" id="estudiante_correo" value="{{ old('estudiante_correo', auth()->user()->email) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-itc-blue-accent focus:border-itc-blue-accent">
                </div>
            </div>

            <div class="mt-8 pt-6 border-t flex justify-end gap-4">
                <a href="{{ route('vacantes.show', $vacante) }}" class="px-6 py-2 bg-gray-600 text-white font-semibold rounded-md hover:bg-gray-700 transition">Cancelar</a>
                <button type="submit" class="px-6 py-2 bg-itc-red-accent text-white font-semibold rounded-md hover:bg-itc-blue-dark transition">
                    <i class="fa-solid fa-paper-plane mr-2"></i>Enviar Postulación
                </button>
            </div>
        </form>
    </div>
</x-public-layout>
