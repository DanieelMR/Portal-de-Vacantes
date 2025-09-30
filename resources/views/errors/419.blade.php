<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesión Expirada - Portal de Vacantes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-auto">
        <div class="bg-white rounded-lg shadow-xl p-8 text-center">
            <!-- Icono de sesión expirada -->
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-yellow-100 mb-6">
                <i class="fas fa-clock text-yellow-600 text-2xl"></i>
            </div>
            
            <!-- Título -->
            <h1 class="text-2xl font-bold text-gray-900 mb-4">
                Sesión Expirada
            </h1>
            
            <!-- Mensaje -->
            <p class="text-gray-600 mb-6">
                Tu sesión ha expirado por seguridad. Por favor, inicia sesión nuevamente para continuar.
            </p>
            
            <!-- Información adicional -->
            <div class="bg-blue-50 rounded-lg p-4 mb-6">
                <div class="flex items-center">
                    <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                    <p class="text-sm text-blue-700">
                        Las sesiones expiran después de 1 hora de inactividad por tu seguridad.
                    </p>
                </div>
            </div>
            
            <!-- Botones de acción -->
            <div class="space-y-3">
                <a href="{{ route('login') }}" 
                   class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition duration-200 flex items-center justify-center">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Iniciar Sesión
                </a>
                
                <a href="{{ route('vacantes.index') }}" 
                   class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-3 px-4 rounded-lg transition duration-200 flex items-center justify-center">
                    <i class="fas fa-home mr-2"></i>
                    Ir al Inicio
                </a>
            </div>
            
            <!-- Mensaje de ayuda -->
            <div class="mt-6 pt-6 border-t border-gray-200">
                <p class="text-xs text-gray-500">
                    ¿Problemas para acceder? 
                    <a href="mailto:admin@cuautla.tecnm.mx" class="text-blue-600 hover:text-blue-800 underline">
                        Contacta al administrador
                    </a>
                </p>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="text-center mt-6">
            <p class="text-sm text-gray-500">
                Portal de Vacantes - TecNM Campus Cuautla
            </p>
        </div>
    </div>

    <script>
        // Auto-redirect después de 30 segundos si no hay interacción
        let redirectTimer = setTimeout(function() {
            window.location.href = "{{ route('login') }}";
        }, 30000);

        // Cancelar auto-redirect si el usuario interactúa
        document.addEventListener('click', function() {
            clearTimeout(redirectTimer);
        });

        document.addEventListener('keypress', function() {
            clearTimeout(redirectTimer);
        });
    </script>
</body>
</html>
