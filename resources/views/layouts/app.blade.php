<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin - {{ config('app.name', 'Portal de Vacantes') }}</title>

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
                        <a href="{{ route('vacantes.index') }}" class="text-gray-600 hover:text-itc-blue-dark transition"><i class="fa-solid fa-briefcase mr-1"></i>Portal Público</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="text-gray-600 hover:text-itc-red-accent transition">
                                <i class="fa-solid fa-right-from-bracket mr-1"></i>Cerrar Sesión
                            </a>
                        </form>
                    </nav>
                </div>
            </div>
        </header>

        <!-- Banner -->
        <div class="bg-itc-blue-dark text-white py-8">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-bold">Panel de Administración</h1>
            </div>
        </div>

        <!-- Page Content -->
        <main class="flex-grow container mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @if (isset($header))
                <div class="mb-6">
                    {{ $header }}
                </div>
            @endif
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="bg-itc-blue-dark text-white">
            <div class="container mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center text-sm">
                    <p>Panel de Administración - Portal de Vacantes IT Cuautla</p>
                    <p>&copy; {{ date('Y') }}</p>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
