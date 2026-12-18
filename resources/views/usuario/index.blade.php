<x-page>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Encabezado y botón de crear -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Lista de Usuarios</h1>
                <p class="text-sm text-gray-500">Gestiona los usuarios registrados en el sistema</p>
            </div>

            <a href="{{ route('usuario.create') }}"
               class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition shadow-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Crear Usuario
            </a>
        </div>

        <!-- Mensaje de confirmación opcional -->
        @if (session('status'))
            <div class="mb-4 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-sm text-green-700">
                {{ session('status') }}
            </div>
        @endif

        <!-- Tabla de usuarios -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">

                    <thead class="bg-gray-50 border-b border-gray-200 text-gray-700 uppercase text-xs font-semibold tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Usuario</th>
                            <th class="px-6 py-4">Correo electrónico</th>
                            <th class="px-6 py-4">Rol</th>
                            <th class="px-6 py-4 text-right">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 text-sm text-gray-600">
                        @foreach ($usuarios as $u)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                    {{ $u->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $u->email }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($u->admin)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                            Admin
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                            Usuario
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        @if(auth()->id() !== $u->id)
                                        <a href="{{ route('usuario.show', $u->id) }}"
                                           class="px-3 py-1.5 border border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white font-medium text-xs rounded-lg transition">
                                            Ver detalles del usuario
                                        </a>
                                        @endif

                                        <form action="{{ route('usuario.toggleAdmin', $u->id) }}"
                                              method="POST"
                                              class="inline-block">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="px-3 py-1.5 border {{ $u->admin ? 'border-amber-600 text-amber-700 hover:bg-amber-600 hover:text-white' : 'border-emerald-600 text-emerald-700 hover:bg-emerald-600 hover:text-white' }} font-medium text-xs rounded-lg transition">
                                                {{ $u->admin ? 'Quitar admin' : 'Hacer admin' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('usuario.destroy', $u->id) }}"
                                              method="POST"
                                              class="inline-block"
                                              onsubmit="return confirm('¿Estás seguro de que deseas eliminar este usuario?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 border border-red-600 text-red-600 hover:bg-red-600 hover:text-white font-medium text-xs rounded-lg transition">
                                                Eliminar usuario
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>

    </div>
</x-page>
   