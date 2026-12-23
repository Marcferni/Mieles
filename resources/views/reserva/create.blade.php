<x-page>


  <!-- para poder pasar a la vista de password confirm tuve que cambiar el metodo del formulario a GET porque password.confirm va por GET -->
  <form method="GET" action="{{ route('password.confirm') }}" class="max-w-md mx-auto">
    @csrf
    <!-- se le paso por campo hidden el id del producto que eso creo que ya lo explique una vez -->
    <div class="mb-5">
       <input type="hidden" id="producto" name="producto" value={{$id}} class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" required />
    </div>
    <div class="mb-5">
      <label for="fecha" class="block mb-2.5 text-sm font-medium text-heading">Fecha de la reserva</label>
      <input type="date" id="fecha" name="fecha" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" required />
    </div>
    <div class="mb-5">
      <label for="direccion" class="block mb-2.5 text-sm font-medium text-heading">Direccion donde entregar la reserva</label>
      <input type="text" id="direccion" name="direccion" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" required />
    </div>
    <div class="mb-5">
   <label for="pago" class="block mb-2.5 text-sm font-medium text-heading">elija una opcion de pago</label>
  <select id="pago" name="pago" class="block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-4 focus:ring-brand-medium shadow-xs placeholder:text-body">
    <option value="fisico">Fisico</option>
    <option value="tarjeta">Tarjeta</option>
  </select>
    </div>
    <button type="submit" class="relative text-blue-700 hover:text-white border border-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center mb-2 dark:border-blue-500 dark:text-blue-500 dark:hover:text-white dark:hover:bg-blue-600 dark:focus:ring-blue-800">Realizar Reserva</button>
  </form>
</x-page>
