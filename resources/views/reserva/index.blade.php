<x-page>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Encabezado y Botón de Crear -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Lista de Reservas pendientes</h1>
            @if(auth()->check() && auth()->user()->admin)
               <a href="{{ route('reserva.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition shadow-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Crear Reserva
                </a>
            @endif
        </div>

        <!-- Tabla Estilizada de reservas no terminadas -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    
                    <!-- Encabezado de la tabla -->
                    <thead class="bg-gray-50 border-b border-gray-200 text-gray-700 uppercase text-xs font-semibold tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Cliente</th>
                            <th class="px-6 py-4">Dirección</th>
                            <th class="px-6 py-4">Fecha</th>
                            <th class="px-6 py-4 text-center">Acciones</th>
                        </tr>
                    </thead>

                    <!-- Cuerpo de la tabla -->
                    <tbody class="divide-y divide-gray-200 text-sm text-gray-600">
                         @foreach($reservas as $r)
                           @if ($r->deleted_at == null && $r->cancelacion == false)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-800">
                                     {{ $r->user->name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $r->direccion }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $r->fecha }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="inline-flex items-center space-x-2">
                                        <!-- Botón Ver Detalles -->
                                        <a href="{{ route('reserva.show', $r->fecha) }}" 
                                           class="px-3 py-1.5 border border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white font-medium text-xs rounded-lg transition">
                                            Ver factura
                                        </a>

                                        <!-- Botón Cancelar / Eliminar (Formulario seguro) -->
                                        <form action="{{ route('reserva.destroy', $r->id) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Estás seguro de cancelar esta reserva?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="px-3 py-1.5 border border-red-600 text-red-600 hover:bg-red-600 hover:text-white font-medium text-xs rounded-lg transition">
                                                Reserva completada
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endif
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
        <h1 class="text-2xl font-bold text-gray-800">Lista de Reservas finalizadas</h1>
        <!--Tabla Estilizada de Reservas Finalizadas -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    
                    <!-- Encabezado de la tabla -->
                    <thead class="bg-gray-50 border-b border-gray-200 text-gray-700 uppercase text-xs font-semibold tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Cliente</th>
                            <th class="px-6 py-4">Dirección</th>
                            <th class="px-6 py-4">Fecha</th>
                            <th class="px-6 py-4 text-center">Acciones</th>
                        </tr>
                    </thead>

                    <!-- Cuerpo de la tabla -->
                    <tbody class="divide-y divide-gray-200 text-sm text-gray-600">
                         @foreach($reservas as $r)
                           @if ($r->deleted_at !== null)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-800">
                                        {{ $r->user->name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $r->direccion }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $r->fecha }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="inline-flex items-center space-x-2">
                                        <!-- Botón Ver Detalles -->
                                        <a href="{{ route('reserva.show', $r->id) }}" 
                                           class="px-3 py-1.5 border border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white font-medium text-xs rounded-lg transition">
                                            Ver factura
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endif
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
       <!--Tabla de reservas canceladas -->
        <h1 class="text-2xl font-bold text-gray-800">Lista de Reservas canceladas</h1>
  <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    
                    <!-- Encabezado de la tabla -->
                    <thead class="bg-gray-50 border-b border-gray-200 text-gray-700 uppercase text-xs font-semibold tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Cliente</th>
                            <th class="px-6 py-4">Dirección</th>
                            <th class="px-6 py-4">Fecha</th>
                            <th class="px-6 py-4 text-center">Acciones</th>
                        </tr>
                    </thead>

                    <!-- Cuerpo de la tabla -->
                    <tbody class="divide-y divide-gray-200 text-sm text-gray-600">
                         @foreach($reservas as $r)
                           @if ($r->deleted_at == null && $r->cancelacion == true)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-800">
                                        {{ $r->user->name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $r->direccion }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $r->fecha }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="inline-flex items-center space-x-2">
                                        <!-- Botón Ver Detalles -->
                                        <a href="{{ route('reserva.show', $r->id) }}" 
                                           class="px-3 py-1.5 border border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white font-medium text-xs rounded-lg transition">
                                            Ver factura
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endif
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</x-page>