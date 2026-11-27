<x-page> 
    <div class="min-h-screen flex items-center justify-center">
            <div class="bg-neutral-primary-soft block max-w-sm p-6 border border-default rounded-base shadow-xs">
                @foreach($productos as $p)
                {{$p->nombre}}
                    <h3 class="mt-6 mb-2 text-2xl font-semibold tracking-tight text-heading text-center">direccion</h3>
                    <p class="text-center">{{$p->direccion}}</p>

                    <h3 class="mt-6 mb-2 text-2xl font-semibold tracking-tight text-heading text-center">fecha</h3>
                    <p class="text-center"> {{$p->fecha}}</p>
                @endforeach
            </div>
        </div>
</x-page>