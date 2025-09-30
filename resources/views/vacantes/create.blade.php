<x-public-layout>
    <div class="bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-gray-800 mb-6"><i class="fa-solid fa-file-pen mr-2"></i>Crear Nueva Vacante</h2>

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

        <form action="{{ route('vacantes.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Columna Izquierda -->
                <div class="space-y-6">
                    <div>
                        <label for="empresa_nombre" class="block text-sm font-medium text-gray-700">Empresa <span class="text-red-500">*</span></label>
                        <input type="text" name="empresa_nombre" id="empresa_nombre" value="{{ old('empresa_nombre') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-itc-blue-accent focus:border-itc-blue-accent">
                    </div>
                    <div>
                        <label for="titulo" class="block text-sm font-medium text-gray-700">Título de la Vacante <span class="text-red-500">*</span></label>
                        <input type="text" name="titulo" id="titulo" value="{{ old('titulo') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-itc-blue-accent focus:border-itc-blue-accent">
                    </div>
                    <div>
                        <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripción <span class="text-red-500">*</span></label>
                        <textarea name="descripcion" id="descripcion" rows="8" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-itc-blue-accent focus:border-itc-blue-accent">{{ old('descripcion') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Carreras Elegibles <span class="text-red-500">*</span></label>
                        <div class="mt-2 space-y-2">
                            @foreach($carreras as $carrera)
                                <div class="flex items-center">
                                    <input id="carrera_{{ $carrera->id }}" name="carreras[]" type="checkbox" value="{{ $carrera->id }}" class="h-4 w-4 rounded border-gray-300 text-itc-blue-accent focus:ring-itc-blue-accent">
                                    <label for="carrera_{{ $carrera->id }}" class="ml-3 block text-sm text-gray-700">{{ $carrera->nombre }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Columna Derecha -->
                <div class="space-y-6">
                    <div>
                        <label for="tipo" class="block text-sm font-medium text-gray-700">Tipo <span class="text-red-500">*</span></label>
                        <select name="tipo" id="tipo" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-itc-blue-accent focus:border-itc-blue-accent">
                            <option value="">Seleccionar...</option>
                            @foreach($tipos as $value => $label)
                                <option value="{{ $value }}" {{ old('tipo') == $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <h4 class="font-semibold text-gray-800">Contacto (Privado)</h4>
                        <p class="text-xs text-gray-500 mb-4">Esta información no será pública.</p>
                        <div class="space-y-4">
                             <div>
                                <label for="reclutador_nombre" class="block text-sm font-medium text-gray-700">Nombre del Reclutador <span class="text-red-500">*</span></label>
                                <input type="text" name="reclutador_nombre" id="reclutador_nombre" value="{{ old('reclutador_nombre') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-itc-blue-accent focus:border-itc-blue-accent">
                            </div>
                            <div>
                                <label for="reclutador_email" class="block text-sm font-medium text-gray-700">Email del Reclutador <span class="text-red-500">*</span></label>
                                <input type="email" name="reclutador_email" id="reclutador_email" value="{{ old('reclutador_email') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-itc-blue-accent focus:border-itc-blue-accent">
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-2 bg-itc-blue-dark text-white font-semibold rounded-md hover:bg-itc-blue-accent transition">
                            <i class="fa-solid fa-paper-plane mr-2"></i>Enviar Vacante
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-public-layout>
