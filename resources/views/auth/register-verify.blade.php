<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificar Código - Portal de Vacantes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    Verificar Email
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Completa tu registro
                </p>
            </div>

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="bg-blue-50 p-4 rounded-lg">
                <p class="text-sm text-blue-800">
                    <strong>Email:</strong> {{ $email }}<br>
                    <strong>Rol asignado:</strong> 
                    @if($role === 'ADMIN')
                        Administrador
                    @elseif($role === 'ALUMNO')
                        Estudiante
                    @elseif($role === 'EMPRESA')
                        Empresa
                    @endif
                </p>
                <p class="text-xs text-blue-600 mt-2">
                    Hemos enviado un código de verificación a tu email. Ingrésalo para completar tu registro.
                </p>
            </div>

            <div class="mt-8 space-y-6">
                <form action="{{ route('register.complete') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-2">Código de verificación</label>
                        <input 
                            id="code" 
                            name="code" 
                            type="text" 
                            maxlength="6"
                            pattern="[0-9]{6}"
                            required 
                            class="appearance-none rounded-md relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 text-center text-lg tracking-widest focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 @error('code') border-red-500 @enderror" 
                            placeholder="000000"
                        >
                        @error('code')
                            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>


                    <div>
                        <button 
                            type="submit" 
                            class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                        >
                            Completar Registro
                        </button>
                    </div>

                    <div class="text-center">
                        <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-500">
                            ← Volver al registro
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Auto-formatear código (solo números)
        document.getElementById('code').addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, '');
        });

    </script>
</body>
</html>
