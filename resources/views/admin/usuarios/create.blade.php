<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Crear Nuevo Editor
        </h2>
    </x-slot>

    <div class="bg-white p-8 rounded-lg shadow-md max-w-2xl mx-auto">
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg">
                <p class="font-bold">Por favor, corrige los siguientes errores:</p>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.usuarios.store') }}" method="POST">
            @csrf
            <div class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nombre</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-itc-blue-accent focus:border-itc-blue-accent">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-itc-blue-accent focus:border-itc-blue-accent" placeholder="servicios@cuautla.tecnm.mx">
                    <p class="mt-1 text-sm text-gray-500">Para editores usar correos del tecnológico sin número al inicio (ej: servicios@cuautla.tecnm.mx)</p>
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Contraseña</label>
                    <input type="password" name="password" id="password" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-itc-blue-accent focus:border-itc-blue-accent">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmar Contraseña</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-itc-blue-accent focus:border-itc-blue-accent">
                </div>
            </div>

            <div class="mt-8 pt-6 border-t flex justify-end gap-4">
                <a href="{{ route('admin.dashboard') }}" class="px-6 py-2 bg-gray-600 text-white font-semibold rounded-md hover:bg-gray-700 transition">Cancelar</a>
                <button type="submit" class="px-6 py-2 bg-itc-blue-dark text-white font-semibold rounded-md hover:bg-itc-blue-accent transition">
                    <i class="fa-solid fa-plus mr-2"></i>Crear Editor
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
