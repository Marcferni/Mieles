<x-page>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        
        <!-- Botón de Volver al catálogo -->
        <div class="mb-6">
            <a href="{{ route('producto.index') }}" 
               class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-800 transition">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Volver al catálogo
            </a>
        </div>

        <!-- Tarjeta de Detalle del Producto -->
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
            @foreach ($objeto as $producto)
            <!-- Imagen Principal -->
            <div class="w-full h-80 bg-gray-100 flex items-center justify-center overflow-hidden">
                @if($producto->imagen)
                    <img src="{{ asset('storage/' . $producto->imagen) }}" 
                         alt="{{ $producto->nombre }}" 
                         class="w-full h-full object-cover">
                @else
                    <span class="text-gray-400 text-base">Sin imagen disponible</span>
                @endif
            </div>

            <!-- Contenido de la Tarjeta -->
            <div class="p-6 sm:p-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-6">
                    {{ $producto->nombre }}
                </h1>
            @endforeach
                <!-- Barra de Acciones (Actualizar y Borrar) -->
                <div class="flex flex-wrap items-center justify-end gap-3 pt-6 border-t border-gray-100">
                    
                    <!-- Botón Actualizar -->
                    <a href="{{ route('producto.edit', $producto->id) }}" 
                       class="inline-flex items-center px-4 py-2 border border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white font-medium text-sm rounded-lg transition">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Actualizar
                    </a>

                    <!-- Botón Borrar -->
                    <form action="{{ route('producto.destroy', $producto->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas borrar este producto?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="inline-flex items-center px-4 py-2 border border-red-600 text-red-600 hover:bg-red-600 hover:text-white font-medium text-sm rounded-lg transition">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Borrar
                        </button>
                    </form>

                </div>

            </div>
        </div>

    </div>
</x-page>