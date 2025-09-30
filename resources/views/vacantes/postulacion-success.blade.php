<x-public-layout>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-8 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100">
                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-itc-blue-dark mt-6">¡Postulación Enviada!</h1>
            <p class="text-gray-600 mt-2">Hemos recibido tu postulación correctamente. La empresa se pondrá en contacto contigo si tu perfil es seleccionado para continuar en el proceso. ¡Mucho éxito!</p>
            <div class="mt-8">
                <a href="{{ route('vacantes.index') }}" class="px-6 py-2 bg-itc-blue-dark text-white rounded-md hover:bg-itc-blue-accent">
                    Ver más oportunidades
                </a>
            </div>
        </div>
    </div>
</x-public-layout>
