<x-page>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Encabezado y Botón de Crear -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Lista de Productos</h1>
            @if(auth()->check() && auth()->user()->admin)
                <a href="{{ route('producto.create') }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition shadow-sm">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Crear Producto
                </a>
            @endif
        </div>

        <!-- Cuadrícula de Productos -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($lista as $producto)
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                    
                    <!-- Imagen del Producto -->
                    <div class="h-48 w-full bg-gray-100 overflow-hidden flex items-center justify-center">
                        @if($producto->imagen)
                            <img src="{{ asset('storage/' . $producto->imagen) }}" 
                                 alt="{{ $producto->nombre }}" 
                                 class="w-full h-full object-cover">
                        @else
                            <span class="text-gray-400 text-sm">Sin imagen</span>
                        @endif
                    </div>

                    <!-- Información y Acciones -->
                    <div class="p-4 flex flex-col flex-grow justify-between">
                     <div class="flex items-center justify-between gap-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 truncate" title="{{ $producto->nombre }}">
                            {{ $producto->nombre }}
                        </h3>
                        <h3  class="text-lg font-semibold text-gray-800 mb-4 truncate" title="{{ $producto->nombre }}">
                            {{ $producto->precio }} €
                        </h3>
                     </div>


                        <div class="flex flex-col gap-2">
                            <a href="{{ route('producto.show', $producto->id) }}" 
                               class="w-full text-center px-4 py-2 border border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white font-medium text-sm rounded-lg transition">
                                Ver detalles
                            </a>

                            <a href="{{ route('reserva.create', $producto->id) }}" 
                               class="w-full text-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg transition shadow-sm">
                                Realizar reserva
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</x-page>