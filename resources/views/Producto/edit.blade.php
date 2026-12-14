<x-page>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        
        <!-- Botón de Volver -->
        <div class="mb-6">
            <a href="{{ route('producto.index') }}" 
               class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-800 transition">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Volver al catálogo
            </a>
        </div>

        <!-- Tarjeta del Formulario -->
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden p-6 sm:p-8">
            
            <h1 class="text-2xl font-bold text-gray-900 mb-6 pb-4 border-b border-gray-100">
                Actualizar Artículo
            </h1>
            @foreach ($cosa as $parte)
            <form action="{{ route('producto.update', $parte->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Campo Nombre -->
                <div>
                    <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">
                        Nombre del Producto
                    </label>
                    <input type="text" 
                           name="nombre" 
                           id="nombre" 
                           value="{{ old('nombre', $parte->nombre) }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" 
                           required />
                </div>

                <!-- Campo Descripción (Opcional, por si lo usas) -->
                <div>
                    <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-2">
                        Descripción
                    </label>
                    <textarea name="descripcion" 
                              id="descripcion" 
                              rows="4" 
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">{{ old('descripcion', $parte->descripcion ?? '') }}
                    </textarea>
                </div>

                <!-- Imagen Actual y Selector de Nueva Imagen -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Imagen del Producto
                    </label>
                    
                    @if($parte->imagen)
                        <div class="mb-4 flex items-center space-x-4">
                            <div class="w-20 h-20 bg-gray-100 rounded-lg overflow-hidden border border-gray-200 flex-shrink-0">
                                <img src="{{ asset('storage/' . $parte->imagen) }}" alt="{{ $parte->nombre }}" class="w-full h-full object-cover">
                            </div>
                            <span class="text-sm text-gray-500">Imagen actual cargada en el sistema. Selecciona una nueva solo si deseas reemplazarla.</span>
                        </div>
                    @endif

                    <input type="file" 
                           name="imagen" 
                           id="imagen" 
                           accept="image/*" 
                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition cursor-pointer" />
                </div>

                <!-- Botones de Acción -->
                <div class="flex items-center justify-end space-x-4 pt-4 border-t border-gray-100">
                    <a href="{{ route('producto.index') }}" 
                       class="px-4 py-2 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium text-sm rounded-lg transition">
                        Cancelar
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg shadow-sm transition">
                        Actualizar
                    </button>
                </div>
            @endforeach
            </form>
        </div>

    </div>
</x-page>