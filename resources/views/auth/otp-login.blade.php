<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Acceso al Portal - Instituto Tecnológico de Cuautla</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-50">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        <!-- Logo y Header -->
        <div class="text-center mb-8">
            <div class="mb-4">
                <h1 class="text-3xl font-bold text-blue-900">Portal de Vacantes</h1>
                <p class="text-blue-600 mt-2">Instituto Tecnológico de Cuautla</p>
            </div>
        </div>

        <!-- Formulario de Login -->
        <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
            
            <!-- Paso 1: Solicitar Email -->
            <div id="email-step" class="space-y-6">
                <div class="text-center">
                    <h2 class="text-xl font-semibold text-gray-900 mb-2">Acceso al Portal</h2>
                    <p class="text-sm text-gray-600">Ingresa tu email para recibir un código de verificación</p>
                </div>

                <form id="email-form" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input id="email" 
                               type="email" 
                               name="email" 
                               required 
                               autocomplete="email" 
                               autofocus
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                               placeholder="tu-email@ejemplo.com">
                        <div id="email-error" class="mt-1 text-sm text-red-600 hidden"></div>
                        <div id="email-help" class="mt-1 text-xs text-gray-500"></div>
                    </div>

                    <button type="submit" 
                            id="send-code-btn"
                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed">
                        <span id="send-code-text">Enviar Código</span>
                        <svg id="send-code-loading" class="hidden animate-spin -mr-1 ml-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                </form>

                <!-- Información de tipos de usuario -->
                <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                    <h3 class="text-sm font-medium text-blue-900 mb-2">Tipos de acceso:</h3>
                    <ul class="text-xs text-blue-700 space-y-1">
                        <li><strong>Estudiantes:</strong> número@cuautla.tecnm.mx</li>
                        <li><strong>Administrador:</strong> admin@cuautla.tecnm.mx</li>
                        <li><strong>Empresas:</strong> cualquier email corporativo</li>
                    </ul>
                </div>
            </div>

            <!-- Paso 2: Verificar Código -->
            <div id="code-step" class="space-y-6 hidden">
                <div class="text-center">
                    <h2 class="text-xl font-semibold text-gray-900 mb-2">Verificar Código</h2>
                    <p class="text-sm text-gray-600">Hemos enviado un código de 6 dígitos a:</p>
                    <p id="sent-email" class="text-sm font-medium text-blue-600 mt-1"></p>
                </div>

                <form id="code-form" class="space-y-4">
                    @csrf
                    <input type="hidden" id="verify-email" name="email">
                    
                    <div>
                        <label for="code" class="block text-sm font-medium text-gray-700">Código de Verificación</label>
                        <input id="code" 
                               type="text" 
                               name="code" 
                               required 
                               maxlength="6"
                               pattern="[0-9]{6}"
                               autocomplete="one-time-code"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-center text-2xl font-mono tracking-widest"
                               placeholder="000000">
                        <div id="code-error" class="mt-1 text-sm text-red-600 hidden"></div>
                        <p class="mt-1 text-xs text-gray-500">El código expira en 10 minutos</p>
                    </div>

                    <button type="submit" 
                            id="verify-code-btn"
                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 disabled:opacity-50 disabled:cursor-not-allowed">
                        <span id="verify-code-text">Verificar Código</span>
                        <svg id="verify-code-loading" class="hidden animate-spin -mr-1 ml-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                </form>

                <!-- Opciones adicionales -->
                <div class="flex justify-between text-sm">
                    <button id="back-to-email" class="text-blue-600 hover:text-blue-500">
                        ← Cambiar email
                    </button>
                    <button id="resend-code" class="text-blue-600 hover:text-blue-500 disabled:opacity-50 disabled:cursor-not-allowed">
                        Reenviar código
                    </button>
                </div>
            </div>

            <!-- Mensajes de estado -->
            <div id="success-message" class="hidden mt-4 p-4 bg-green-50 border border-green-200 rounded-md">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p id="success-text" class="text-sm font-medium text-green-800"></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-8 text-center text-xs text-gray-500">
            <p>&copy; {{ date('Y') }} Instituto Tecnológico de Cuautla</p>
            <p class="mt-1">Portal de Vacantes y Prácticas Profesionales</p>
        </div>
    </div>

    <script>
        // Variables globales
        let currentEmail = '';
        let resendCooldown = 0;

        // Elementos del DOM
        const emailStep = document.getElementById('email-step');
        const codeStep = document.getElementById('code-step');
        const emailForm = document.getElementById('email-form');
        const codeForm = document.getElementById('code-form');
        const emailInput = document.getElementById('email');
        const codeInput = document.getElementById('code');
        const sendCodeBtn = document.getElementById('send-code-btn');
        const verifyCodeBtn = document.getElementById('verify-code-btn');
        const backToEmailBtn = document.getElementById('back-to-email');
        const resendCodeBtn = document.getElementById('resend-code');

        // Configurar CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Manejar envío de email
        emailForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const email = emailInput.value.trim();
            if (!email) return;

            setLoading(sendCodeBtn, 'send-code-loading', 'send-code-text', true);
            clearError('email-error');

            try {
                const response = await fetch('/auth/request-code', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ email })
                });

                const data = await response.json();

                if (data.success) {
                    currentEmail = email;
                    document.getElementById('sent-email').textContent = email;
                    document.getElementById('verify-email').value = email;
                    
                    showStep('code');
                    showSuccess(data.message);
                    
                    // Enfocar el input del código
                    setTimeout(() => codeInput.focus(), 100);
                } else {
                    showError('email-error', data.message);
                }
            } catch (error) {
                showError('email-error', 'Error de conexión. Intenta nuevamente.');
            } finally {
                setLoading(sendCodeBtn, 'send-code-loading', 'send-code-text', false);
            }
        });

        // Manejar verificación de código
        codeForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const code = codeInput.value.trim();
            if (!code || code.length !== 6) {
                showError('code-error', 'El código debe tener 6 dígitos.');
                return;
            }

            setLoading(verifyCodeBtn, 'verify-code-loading', 'verify-code-text', true);
            clearError('code-error');

            try {
                const response = await fetch('/auth/verify-code', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ 
                        email: currentEmail, 
                        code: code 
                    })
                });

                const data = await response.json();

                if (data.success) {
                    showSuccess(data.message + ' Redirigiendo...');
                    
                    // Redirigir después de un breve delay
                    setTimeout(() => {
                        window.location.href = data.redirect_url;
                    }, 1500);
                } else {
                    showError('code-error', data.message);
                }
            } catch (error) {
                showError('code-error', 'Error de conexión. Intenta nuevamente.');
            } finally {
                setLoading(verifyCodeBtn, 'verify-code-loading', 'verify-code-text', false);
            }
        });

        // Botón volver al email
        backToEmailBtn.addEventListener('click', () => {
            showStep('email');
            codeInput.value = '';
            clearError('code-error');
        });

        // Botón reenviar código
        resendCodeBtn.addEventListener('click', async () => {
            if (resendCooldown > 0) return;

            resendCodeBtn.disabled = true;
            
            try {
                const response = await fetch('/auth/request-code', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ email: currentEmail })
                });

                const data = await response.json();
                
                if (data.success) {
                    showSuccess('Código reenviado exitosamente.');
                    startResendCooldown();
                } else {
                    showError('code-error', data.message);
                }
            } catch (error) {
                showError('code-error', 'Error reenviando código.');
            }
        });

        // Funciones auxiliares
        function showStep(step) {
            if (step === 'email') {
                emailStep.classList.remove('hidden');
                codeStep.classList.add('hidden');
            } else {
                emailStep.classList.add('hidden');
                codeStep.classList.remove('hidden');
            }
        }

        function setLoading(button, loadingId, textId, loading) {
            const loadingEl = document.getElementById(loadingId);
            const textEl = document.getElementById(textId);
            
            button.disabled = loading;
            
            if (loading) {
                loadingEl.classList.remove('hidden');
                textEl.textContent = 'Procesando...';
            } else {
                loadingEl.classList.add('hidden');
                textEl.textContent = button === sendCodeBtn ? 'Enviar Código' : 'Verificar Código';
            }
        }

        function showError(elementId, message) {
            const errorEl = document.getElementById(elementId);
            errorEl.textContent = message;
            errorEl.classList.remove('hidden');
        }

        function clearError(elementId) {
            const errorEl = document.getElementById(elementId);
            errorEl.classList.add('hidden');
        }

        function showSuccess(message) {
            const successEl = document.getElementById('success-message');
            const successText = document.getElementById('success-text');
            
            successText.textContent = message;
            successEl.classList.remove('hidden');
            
            // Ocultar después de 5 segundos
            setTimeout(() => {
                successEl.classList.add('hidden');
            }, 5000);
        }

        function startResendCooldown() {
            resendCooldown = 60;
            const originalText = resendCodeBtn.textContent;
            
            const updateCooldown = () => {
                if (resendCooldown > 0) {
                    resendCodeBtn.textContent = `Reenviar código (${resendCooldown}s)`;
                    resendCooldown--;
                    setTimeout(updateCooldown, 1000);
                } else {
                    resendCodeBtn.textContent = originalText;
                    resendCodeBtn.disabled = false;
                }
            };
            
            updateCooldown();
        }

        // Auto-format código input
        codeInput.addEventListener('input', (e) => {
            e.target.value = e.target.value.replace(/\D/g, '').substring(0, 6);
        });

        // Auto-submit cuando se completa el código
        codeInput.addEventListener('input', (e) => {
            if (e.target.value.length === 6) {
                setTimeout(() => codeForm.dispatchEvent(new Event('submit')), 500);
            }
        });
    </script>
</body>
</html>
