<x-page>
    <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <!-- Tarjeta de Perfil del Usuario -->
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden text-center p-8">
            
            <!-- Avatar / Imagen de Perfil -->
            <div class="relative w-28 h-28 mx-auto mb-6 rounded-full bg-gray-100 border-4 border-white shadow-md overflow-hidden flex items-center justify-center">
                @if (!empty($usuario->imagen) && \Illuminate\Support\Str::contains($usuario->imagen, '/'))
                    <img src="{{ asset('storage/' . $usuario->imagen) }}"
                            alt="{{ $usuario->nombre }}"
                            class="w-full h-full object-cover">
                @else
                    <!-- Icono o inicial por defecto si no tiene imagen -->
                    <span class="text-3xl font-bold text-blue-600">
                        {{ strtoupper(substr($usuario->name ?? 'U', 0, 1)) }}
                    </span>
                @endif
            </div>

            <!-- Información del Usuario -->
            <h1 class="text-2xl font-bold text-gray-900 mb-1">
                {{ $usuario->name }}
            </h1>
            <p class="text-sm text-gray-500 mb-8">
                {{ $usuario->email }}
            </p>

            <!-- Acciones adicionales o separador -->
              @if(auth()->id() == $usuario->id)
            <div class="pt-6 border-t border-gray-100 flex justify-center gap-3">
                <a href="{{ route('usuario.edit', $usuario->id) }}" 
                class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg shadow-sm transition">
                    Editar
                </a>
                @endif
                @if(auth()->user()->admin)
                    <a href="{{ route('usuario.index') }}" class="px-5 py-2 bg-blue-600 
                    hover:bg-blue-700 text-white font-medium text-sm rounded-lg shadow-sm transition">
                        Volver a usuarios
                    </a>
                @endif
            </div>

        </div>
    </div>
</x-page>