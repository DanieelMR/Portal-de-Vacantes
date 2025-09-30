<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Portal de Vacantes') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-itc-gray-bg text-gray-800">
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    <!-- Logos -->
                    <div class="flex items-center space-x-4">
                        <a href="/">
                            <div class="bg-gray-200 h-12 w-24 flex items-center justify-center rounded text-gray-500">Logo ITC</div>
                        </a>
                        <a href="/">
                            <div class="bg-gray-200 h-12 w-24 flex items-center justify-center rounded text-gray-500">Logo TCN</div>
                        </a>
                    </div>

                    <!-- Navigation Links -->
                    <nav class="hidden md:flex items-center space-x-6 text-sm font-semibold">
                        <a href="{{ route('vacantes.index') }}" class="text-gray-600 hover:text-itc-blue-dark transition"><i class="fa-solid fa-briefcase mr-1"></i>Vacantes</a>
                        
                        @auth
                            @if(auth()->user()->hasAnyRole(['EMPRESA', 'ADMIN']))
                                <a href="{{ route('vacantes.create') }}" class="text-gray-600 hover:text-itc-blue-dark transition"><i class="fa-solid fa-file-pen mr-1"></i>Publicar Vacante</a>
                            @endif
                            
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-itc-blue-dark transition">
                                    <i class="fa-solid fa-cog mr-1"></i>Administración
                                </a>
                            @endif
                            
                            <div class="flex items-center space-x-4">
                                <span class="text-xs text-gray-500">
                                    {{ auth()->user()->name }} 
                                    <span class="text-blue-600">({{ auth()->user()->rol }})</span>
                                </span>
                                <form method="POST" action="{{ route('logout') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-gray-600 hover:text-red-600 transition text-xs">
                                        <i class="fa-solid fa-right-from-bracket mr-1"></i>Salir
                                    </button>
                                </form>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                                Acceso
                            </a>
                        @endauth
                    </nav>
                </div>
            </div>
        </header>

        <!-- Banner -->
        <div class="bg-itc-blue-dark text-white py-12">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-4xl font-bold">Portal de Vacantes IT Cuautla</h1>
                <p class="mt-2 text-lg text-gray-300">Encuentra las mejores oportunidades de Servicio Social y Residencias Profesionales</p>
            </div>
        </div>

        <!-- Page Content -->
        <main class="flex-grow container mx-auto px-4 sm:px-6 lg:px-8 py-8">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="bg-itc-blue-dark text-white">
            <div class="container mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center text-sm">
                    <p>Portal oficial de vacantes para Servicio Social y Residencias Profesionales</p>
                    <div class="flex space-x-6">
                        <a href="{{ route('vacantes.index') }}" class="hover:underline">Ver Vacantes</a>
                        @auth
                            @if(auth()->user()->hasAnyRole(['EMPRESA', 'ADMIN']))
                                <a href="{{ route('vacantes.create') }}" class="hover:underline">Publicar Vacante</a>
                            @endif
                            <a href="/admin/dashboard" class="hover:underline">Portal</a>
                        @else
                            <a href="{{ route('login') }}" class="hover:underline">Acceso</a>
                        @endauth
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>