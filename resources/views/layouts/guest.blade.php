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
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-grow container mx-auto px-4 sm:px-6 lg:px-8 py-12 flex items-center justify-center">
            <div class="w-full sm:max-w-md">
                {{ $slot }}
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-itc-blue-dark text-white">
            <div class="container mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <div class="text-center text-sm">
                    <p>&copy; {{ date('Y') }} Tecnológico Nacional de México Campus Cuautla. Todos los derechos reservados.</p>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
