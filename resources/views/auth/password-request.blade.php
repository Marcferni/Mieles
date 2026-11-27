<x-page>
    <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8 py-12">
        
        <!-- Tarjeta del Formulario de Recuperación -->
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden p-6 sm:p-8">
            
            <div class="text-center mb-6 pb-4 border-b border-gray-100">
                <h1 class="text-2xl font-bold text-gray-900 mb-2">¿Olvidaste la contraseña?</h1>
                <p class="text-sm text-gray-500">Introduce tu dirección de correo para mandarte una nueva contraseña.</p>
            </div>

            <!-- Mensaje de estado de sesión (si Laravel lo envía al enviar el correo) -->
            @if (session('status'))
                <div class="mb-4 text-sm font-medium text-green-600 bg-green-50 p-3 rounded-lg border border-green-200">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <!-- Campo Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Email
                    </label>
                    <input type="email" 
                           name="email" 
                           id="email" 
                           value="{{ old('email') }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition text-sm" 
                           required autofocus />
                </div>

                <!-- Acciones (Enlace para volver a iniciar sesión y Botón de Enviar) -->
                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <a href="{{ route('login') }}" 
                       class="text-xs sm:text-sm font-medium text-blue-600 hover:text-blue-800 transition">
                        ¿Ya te acuerdas? <br> Iniciar sesión
                    </a>

                    <button type="submit" 
                            class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg shadow-sm transition">
                        Crear nueva contraseña
                    </button>
                </div>

            </form>
        </div>

    </div>
</x-page>