<x-page>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Dos tablas horizontales -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

            <!-- TABLA PRODUCTOS NO RECIBIDOS -->
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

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
                             @foreach($p->Reserva as $p1)
                              @foreach($p1->Producto as $p2)
                                @if($p1->deleted_at == null && $p1->cancelacion == false)

                                    <tr class="hover:bg-gray-50 transition">

                                        <td class="px-6 py-4 font-medium text-gray-800">
                                            {{ $p->name }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $p1->direccion }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $p1->fecha }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <form action="{{ route('reserva.cancelarReserva', $p1->fecha) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" 
                                                    class="px-3 py-1.5 border border-red-600 text-red-600 hover:bg-red-600 hover:text-white font-medium text-xs rounded-lg transition">
                                                Cancelar reserva
                                            </button>
                                        </form>
                                        </td>

                                    </tr>

                                 @endif
                                @endforeach
                              @endforeach
                            @endforeach

                        </tbody>
                    </table>
            </div>
        </div>
    </div>
</x-page>