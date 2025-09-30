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

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-itc-gray-bg">
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="bg-itc-blue-dark shadow-md text-white">
            <nav class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Logo -->
                    <div class="flex-shrink-0">
                        <a href="/" class="flex items-center space-x-2">
                            {{-- <img class="h-8 w-auto" src="/path/to/logo.png" alt="Logo"> --}}
                            <span class="font-bold text-xl">Portal de Vacantes</span>
                        </a>
                    </div>

                    <!-- Navigation Links -->
                    <div class="hidden md:flex md:space-x-8">
                        <a href="{{ route('vacantes.index') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-itc-blue-accent focus:outline-none focus:bg-itc-blue-accent transition">Ver Vacantes</a>
                        <a href="{{ route('vacantes.create') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-itc-blue-accent focus:outline-none focus:bg-itc-blue-accent transition">Publicar una Vacante</a>
                    </div>

                    <!-- Mobile menu button -->
                    <div class="-mr-2 flex md:hidden">
                        <button type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-itc-blue-accent focus:outline-none focus:bg-itc-blue-accent focus:text-white transition">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </nav>
        </header>

        <!-- Page Content -->
        <main class="flex-grow">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="bg-itc-blue-dark text-white mt-12">
            <div class="container mx-auto py-8 px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <p>&copy; {{ date('Y') }} Tecnológico Nacional de México Campus Cuautla. Todos los derechos reservados.</p>
                    <p class="text-sm mt-2">Carretera Federal México-Oaxaca S/N, 62740 Cuautla, Mor.</p>
                    <p class="text-sm">Tel: (735) 352-2589</p>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
