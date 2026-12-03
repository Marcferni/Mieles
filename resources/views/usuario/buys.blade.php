<x-page>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Dos tablas horizontales -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

            <!-- TABLA PRODUCTOS NO RECIBIDOS -->
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

                <div class="px-6 py-4  border-b border-gray-200">
                    <h2 class="text-2xl text-center font-bold text-blue-500">
                        Productos no recibidos
                    </h2>
                </div>

                    <table class="w-full text-left border-collapse">

                        <thead class="bg-gray-50 border-b border-gray-200 text-gray-700 uppercase text-xs font-semibold tracking-wider">
                            <tr>
                                <th class="px-6 py-4">Producto</th>
                                <th class="px-6 py-4">Dirección</th>
                                <th class="px-6 py-4">Fecha</th>
                            </tr>
                        </thead>

                        <tbody class="text-sm text-gray-600">

                            @foreach($productos as $p)
                                @if($p->deleted_at !== null)

                                    <tr class="hover:bg-gray-50 transition">

                                        <td class="px-6 py-4 font-medium text-gray-800">
                                            {{ $p->nombre }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $p->direccion }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $p->fecha }}
                                        </td>

                                    </tr>

                                @endif
                            @endforeach

                        </tbody>
                    </table>
            </div>


            <!-- TABLA PRODUCTOS RECIBIDOS -->
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-2xl text-center font-bold text-blue-500">
                        Productos recibidos
                    </h2>
                </div>

                    <table class="w-full text-left border-collapse">

                        <thead class="bg-gray-50 border-b border-gray-200 text-gray-700 uppercase text-xs font-semibold tracking-wider">
                            <tr>
                                <th class="px-6 py-4">Producto</th>
                                <th class="px-6 py-4">Dirección</th>
                                <th class="px-6 py-4">Fecha</th>
                            </tr>
                        </thead>

                        <tbody class="text-sm text-gray-600">

                            @foreach($productos as $p)
                                @if($p->deleted_at == null)

                                    <tr class="hover:bg-gray-50 transition">

                                        <td class="px-6 py-4 font-medium text-gray-800">
                                            {{ $p->nombre }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $p->direccion }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $p->fecha }}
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