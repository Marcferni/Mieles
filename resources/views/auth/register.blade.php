<x-page>
    <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8 py-12">
        
        <!-- Tarjeta del Formulario de Registro -->
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden p-6 sm:p-8">
            
            <h1 class="text-2xl font-bold text-gray-900 mb-4 pb-4 border-b border-gray-100 text-center">
                Crear una Cuenta
            </h1>

            <!-- Botón para mostrar/ocultar las condiciones debajo de cada input -->
            <div class="mb-5">
                <button type="button"
                        id="toggle-requirements-btn"
                        class="inline-flex items-center px-3 py-1.5 border border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white font-medium text-xs rounded-lg transition">
                    Mostrar condiciones
                </button>
            </div>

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
                    <p data-input-condition class="hidden mt-1.5 text-xs text-gray-500">
                        Obligatorio, entre 3 y 255 caracteres y único.
                    </p>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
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
                    <p data-input-condition class="hidden mt-1.5 text-xs text-gray-500">
                        Obligatorio, en minúsculas, formato usuario@dominio.extensión (máx. 255 caracteres) y único.
                    </p>
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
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
                    <div id="password-rules" data-input-condition class="hidden mt-2 text-xs space-y-1">
                        <p id="rule-length" class="text-red-600">✗ Mínimo 12 caracteres</p>
                        <p id="rule-upper" class="text-red-600">✗ Al menos una mayúscula</p>
                        <p id="rule-lower" class="text-red-600">✗ Al menos una minúscula</p>
                        <p id="rule-number" class="text-red-600">✗ Al menos un número</p>
                        <p id="rule-symbol" class="text-red-600">✗ Al menos un símbolo</p>
                    </div>
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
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
                    <p data-input-condition class="hidden mt-1.5 text-xs text-gray-500">
                        Debe coincidir exactamente con la contraseña introducida.
                    </p>
                    <p id="password-match-message" class="mt-1 text-sm"></p>
                </div>

                <!-- Acciones (Enlace de inicio de sesión y Botón de Registro) -->
                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <a href="{{ route('login') }}" 
                       class="text-xs sm:text-sm font-medium text-blue-600 hover:text-blue-800 transition">
                        ¿Tienes ya una cuenta?
                    </a>

                    <button
                        id="register-button"
                        type="submit"
                        disabled
                        class="px-5 py-2 bg-gray-400 text-white font-medium text-sm rounded-lg shadow-sm cursor-not-allowed">
                        Registrar Usuario
                    </button>
                </div>

            </form>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggleBtn = document.getElementById('toggle-requirements-btn');
            const conditions = document.querySelectorAll('[data-input-condition]');
            const password = document.getElementById('password');
            const confirmation = document.getElementById('password_confirmation');
            const matchMessage = document.getElementById('password-match-message');
            const button = document.getElementById('register-button');

            toggleBtn.addEventListener('click', () => {
                let isHidden = false;
                conditions.forEach((el) => {
                    isHidden = el.classList.toggle('hidden');
                });
                toggleBtn.textContent = isHidden ? 'Mostrar condiciones' : 'Ocultar condiciones';
            });

            function setRule(id, valid) {
                const element = document.getElementById(id);
                element.className = valid ? 'text-green-600' : 'text-red-600';
                element.textContent = element.textContent.replace(/^[✓✗]/, valid ? '✓' : '✗');
            }

            function validatePassword() {
                const value = password.value;

                const length = value.length >= 12;
                const upper = /[A-Z]/.test(value);
                const lower = /[a-z]/.test(value);
                const number = /[0-9]/.test(value);
                const symbol = /[^A-Za-z0-9]/.test(value);

                setRule('rule-length', length);
                setRule('rule-upper', upper);
                setRule('rule-lower', lower);
                setRule('rule-number', number);
                setRule('rule-symbol', symbol);

                const passwordValid = length && upper && lower && number && symbol;
                const passwordsMatch = value !== '' && value === confirmation.value;

                if (confirmation.value !== '') {
                    if (passwordsMatch) {
                        matchMessage.textContent = '✓ Las contraseñas coinciden';
                        matchMessage.className = 'mt-1 text-sm text-green-600';
                    } else {
                        matchMessage.textContent = '✗ Las contraseñas no coinciden';
                        matchMessage.className = 'mt-1 text-sm text-red-600';
                    }
                } else {
                    matchMessage.textContent = '';
                }

                button.disabled = !(passwordValid && passwordsMatch);
                button.className = button.disabled
                    ? 'px-5 py-2 bg-gray-400 text-white font-medium text-sm rounded-lg shadow-sm cursor-not-allowed'
                    : 'px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg shadow-sm transition';
            }

            password.addEventListener('input', validatePassword);
            confirmation.addEventListener('input', validatePassword);
        });
    </script>
</x-page>