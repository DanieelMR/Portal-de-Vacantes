<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editando Vacante: <span class="text-itc-blue-dark">{{ $vacante->titulo }}</span>
        </h2>
    </x-slot>

    <div class="bg-white p-8 rounded-lg shadow-md">
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg">
                <p class="font-bold">Por favor, corrige los siguientes errores:</p>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                                    <div class="sm:col-span-3">
                                        <label for="reclutador_telefono" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-300">Teléfono</label>
                                        <input type="tel" name="reclutador_telefono" id="reclutador_telefono" value="{{ old('reclutador_telefono', $vacante->reclutador_telefono) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                    <div class="sm:col-span-3">
                                        <label for="reclutador_linkedin" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-300">LinkedIn</label>
                                        <input type="url" name="reclutador_linkedin" id="reclutador_linkedin" value="{{ old('reclutador_linkedin', $vacante->reclutador_linkedin) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                </div>
                            </div>

                            <!-- Detalles del Puesto -->
                            <div class="border-b border-gray-200 dark:border-gray-700 pb-8">
                                <h3 class="text-base font-semibold leading-7 text-gray-900 dark:text-gray-100">Detalles del Puesto</h3>
                                <div class="mt-4 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                                    <div class="col-span-full">
                                        <label for="titulo" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-300">Título del Puesto</label>
                                        <input type="text" name="titulo" id="titulo" value="{{ old('titulo', $vacante->titulo) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                    <div class="col-span-full">
                                        <label for="descripcion" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-300">Descripción del Puesto</label>
                                        <textarea name="descripcion" id="descripcion" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500">{{ old('descripcion', $vacante->descripcion) }}</textarea>
                                    </div>
                                    <div class="col-span-full">
                                        <label for="habilidades" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-300">Habilidades Requeridas</label>
                                        <textarea name="habilidades" id="habilidades" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500">{{ old('habilidades', $vacante->habilidades) }}</textarea>
                                    </div>
                                    <div class="col-span-full">
                                        <label for="requisitos_academicos" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-300">Requisitos Académicos</label>
                                        <textarea name="requisitos_academicos" id="requisitos_academicos" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500">{{ old('requisitos_academicos', $vacante->requisitos_academicos) }}</textarea>
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="tipo" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-300">Tipo</label>
                                        <select name="tipo" id="tipo" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500">
                                            <option value="servicio_social" {{ old('tipo', $vacante->tipo) == 'servicio_social' ? 'selected' : '' }}>Servicio Social</option>
                                            <option value="residencia" {{ old('tipo', $vacante->tipo) == 'residencia' ? 'selected' : '' }}>Residencia</option>
                                            <option value="bolsa_de_trabajo" {{ old('tipo', $vacante->tipo) == 'bolsa_de_trabajo' ? 'selected' : '' }}>Bolsa de Trabajo</option>
                                        </select>
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="modalidad" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-300">Modalidad</label>
                                        <select name="modalidad" id="modalidad" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500">
                                            <option value="Presencial" {{ old('modalidad', $vacante->modalidad) == 'Presencial' ? 'selected' : '' }}>Presencial</option>
                                            <option value="Virtual" {{ old('modalidad', $vacante->modalidad) == 'Virtual' ? 'selected' : '' }}>Virtual</option>
                                            <option value="Híbrido" {{ old('modalidad', $vacante->modalidad) == 'Híbrido' ? 'selected' : '' }}>Híbrido</option>
                                        </select>
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="duracion" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-300">Duración</label>
                                        <input type="text" name="duracion" id="duracion" value="{{ old('duracion', $vacante->duracion) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="horario" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-300">Horario</label>
                                        <input type="text" name="horario" id="horario" value="{{ old('horario', $vacante->horario) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="numero_posiciones" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-300">Número de Posiciones</label>
                                        <input type="number" name="numero_posiciones" id="numero_posiciones" value="{{ old('numero_posiciones', $vacante->numero_posiciones) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                </div>
                            </div>

                            <!-- Beneficios -->
                            <div class="border-b border-gray-200 dark:border-gray-700 pb-8">
                                <h3 class="text-base font-semibold leading-7 text-gray-900 dark:text-gray-100">Beneficios</h3>
                                <div class="mt-4 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                                    <div class="col-span-full">
                                        <label for="remuneracion_texto" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-300">Remuneración (Texto Privado)</label>
                                        <input type="text" name="remuneracion_texto" id="remuneracion_texto" value="{{ old('remuneracion_texto', $vacante->remuneracion_texto) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                    <div class="col-span-full">
                                        <label for="beneficios_adicionales" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-300">Beneficios Adicionales</label>
                                        <textarea name="beneficios_adicionales" id="beneficios_adicionales" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500">{{ old('beneficios_adicionales', $vacante->beneficios_adicionales) }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Proceso de Selección -->
                            <div class="border-b border-gray-200 dark:border-gray-700 pb-8">
                                <h3 class="text-base font-semibold leading-7 text-gray-900 dark:text-gray-100">Proceso de Selección</h3>
                                <div class="mt-4 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                                    <div class="col-span-full">
                                        <label for="documentos_requeridos" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-300">Documentos Requeridos</label>
                                        <textarea name="documentos_requeridos" id="documentos_requeridos" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500">{{ old('documentos_requeridos', $vacante->documentos_requeridos) }}</textarea>
                                    </div>
                                    <div class="col-span-full">
                                        <label for="proceso_seleccion" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-300">Descripción del Proceso</label>
                                        <textarea name="proceso_seleccion" id="proceso_seleccion" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500">{{ old('proceso_seleccion', $vacante->proceso_seleccion) }}</textarea>
                                    </div>
                                    <div class="sm:col-span-3">
                                        <label for="fecha_inicio_estimada" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-300">Fecha de Inicio Estimada</label>
                                        <input type="date" name="fecha_inicio_estimada" id="fecha_inicio_estimada" value="{{ old('fecha_inicio_estimada', $vacante->fecha_inicio_estimada) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="mt-8 flex justify-end gap-4">
                            <a href="{{ url()->previous() }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">Cancelar</a>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Actualizar Vacante</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
