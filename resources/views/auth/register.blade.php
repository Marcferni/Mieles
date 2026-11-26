<x-page>
    <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8 py-12">
        
        <!-- Tarjeta del Formulario de Registro -->
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden p-6 sm:p-8">
            
            <h1 class="text-2xl font-bold text-gray-900 mb-6 pb-4 border-b border-gray-100 text-center">
                Crear una Cuenta
            </h1>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <!-- Campo Nombre -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Nombre
                    </label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           value="{{ old('name') }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition text-sm" 
                           required autofocus />
                </div>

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
                           required />
                </div>

                <!-- Campo Contraseña -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Contraseña
                    </label>
                    <input type="password" 
                           name="password" 
                           id="password" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition text-sm" 
                           required />
                </div>

                <!-- Campo Confirmar Contraseña -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Confirmar Contraseña
                    </label>
                    <input type="password" 
                           name="password_confirmation" 
                           id="password_confirmation" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition text-sm" 
                           required />
                </div>

                <!-- Acciones (Enlace de inicio de sesión y Botón de Registro) -->
                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <a href="{{ route('login') }}" 
                       class="text-xs sm:text-sm font-medium text-blue-600 hover:text-blue-800 transition">
                        ¿Tienes ya una cuenta?
                    </a>

                    <button type="submit" 
                            class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg shadow-sm transition">
                        Registrar Usuario
                    </button>
                </div>

            </form>
        </div>

    </div>
</x-page>