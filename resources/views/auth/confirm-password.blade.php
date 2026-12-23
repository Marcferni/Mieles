<x-page>


        //esta es ka vista por defecto de confirm password,es un simple formulario que pasara hacia su metodo de comprobacion(imaginatelo
        como si fuera un store para entender mecanica)
        <div class="mb-4 text-sm text-gray-600">
             Para poder finalizar una compra meta su contraseña de usuario
        </div>

      
        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf
{{ session('producto')[3] }}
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
                @if(session('producto')[3] == "tarjeta")
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Numero de la tarjeta
                    </label>
                    <input type="password" 
                           id="password_confirmation" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition text-sm" 
                           required />
                </div>
                @endif
               <button type="submit" class="relative text-blue-700 hover:text-white border border-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center mb-2 dark:border-blue-500 dark:text-blue-500 dark:hover:text-white dark:hover:bg-blue-600 dark:focus:ring-blue-800">Realizar Reserva</button>
        </form>
</x-page>