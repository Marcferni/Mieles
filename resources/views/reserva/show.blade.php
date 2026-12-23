<x-page>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <!-- Encabezado y botón de volver -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Detalle de la Reserva</h1>
                <p class="text-sm text-gray-500">Productos incluidos en esta reserva</p>
            </div>

            <a href="{{ route('reserva.index') }}"
               class="inline-flex items-center px-4 py-2 border border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white font-medium text-sm rounded-lg transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Volver a las reservas
            </a>
        </div>

        <!-- Cuadrícula de productos de la reserva -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($cards as $p)
                @foreach ($p->Producto as $v)
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden flex flex-col justify-between hover:shadow-md transition">

                        <!-- Imagen del producto -->
                        <div class="w-full h-48 bg-gray-100 flex items-center justify-center overflow-hidden">
                            @if (!empty($v->imagen) && \Illuminate\Support\Str::contains($v->imagen, '/'))
                                <img src="{{ asset('storage/' . $v->imagen) }}"
                                     alt="{{ $v->nombre }}"
                                     class="w-full h-full object-cover">
                            @else
                                <span class="text-sm text-gray-400">Sin imagen</span>
                            @endif
                        </div>

                        <!-- Nombre y descripción -->
                        <div class="p-5 flex-grow">
                            <div class="flex items-center justify-between gap-4">
                            <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                Nombre
                            </span>
                            <h2 class="text-lg font-bold text-gray-900">
                                {{ $v->nombre }}
                            </h2>
                            <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                precio
                            </span>
                            <h2 class="text-lg font-bold text-gray-900">
                                {{ $v->precio }} €
                            </h2>
                            </div>

                            <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                Descripción
                            </span>
                            <p class="text-sm text-gray-600 mt-0.5 leading-relaxed">
                                {{ $v->descripcion }}
                            </p>
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>
       <div class="w-full bg-white border border-gray-200 rounded-xl shadow-sm px-6 py-4 mt-4 flex items-center justify-between">

    <span class="text-sm font-semibold uppercase tracking-wider text-gray-500">
        Precio Total
    </span>

    <p class="text-xl font-bold text-gray-800">
        {{ $total }} €
    </p>

</div>
    </div>
</x-page>