<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reserva;
use Illuminate\Support\Facades\DB;

use App\Http\Middleware\AdminMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;


class ReservaController extends Controller implements HasMiddleware
{

    public static function middleware(): array
    {
         return [
            new Middleware(
                AdminMiddleware::class,
                except: ['create','cancelarReserva']
            ),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mypickups = Reserva::with('User')->withTrashed()->get()->unique('fecha');
        return view('reserva.index')->with('reservas',$mypickups);

        /**
         * esto tambien puedes hacerlo asi
         * $mypickups = Reserva::select('users.nombre,reservas.direccion,reservas.fecha)->join('users','users.id','reservas.id_user)
         *->distinct()->get();
         * 
         */
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        foreach ($request->query() as $r => $v) {
           $id = $r;
        }
        return view('reserva.create')->with('id',$id);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $reservaN = new Reserva();
        $reservaN->fecha = $request->fecha;
        $reservaN->direccion = $request->direccion;
        $reservaN->id_user = auth()->id();
        $id_producto = $request->producto;
        $reservaN->saveOrFail();
        $reservaN->Producto()->attach($id_producto);
        return redirect()->route('reserva.index'); 
    
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
          $cards =  Reserva::withTrashed()->with('Producto')->where('fecha',$id)->get();
          $total =  Reserva::withTrashed()->with('Producto')->where('fecha',$id)->get()->sum(fn($reserva) => $reserva->Producto->sum('precio'));
          return view('reserva.show')->with('cards',$cards)->with('total',$total);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $resevaB = Reserva::findorFail($id);
        $resevaB->Producto()->detach();
        $resevaB->delete();
        return redirect()->route('reserva.index');   
    }

      public function guardarAutorizado($newproducto)
    {
        //esto es guardar autorizado que solo es un metodo copia de store solo cambiando que recibire el objeto $newproducto
        
        $reservaN = new Reserva();
        $reservaN->fecha =  $newproducto[1];
        $reservaN->direccion = $newproducto[2];
        $reservaN->id_user = auth()->id();
        $id_producto = $newproducto[0];
        $reservaN->cancelacion = 0;
        $reservaN->saveOrFail();
        $reservaN->Producto()->attach($id_producto);
        session()->forget('producto');
        return redirect()->route('reserva.index'); 
    
    }
    public function cancelarReserva($fecha) {
        $reservas = Reserva::where('fecha', $fecha)->get();

foreach ($reservas as $reserva) {
    $reserva->cancelacion = !$reserva->cancelacion;
    $reserva->save();
}

return redirect()->route('producto.index');
    }
}
