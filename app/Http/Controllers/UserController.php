<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $usuarios = User::all();
        return view('usuario.index')->with('usuarios',$usuarios);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('usuario.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $usuario = new User();
        $usuario->name = $request->name;
        $usuario->email = $request->email;
        $usuario->password = $request->password;
        $usuario->saveOrFail();
        return redirect()->route('usuario.index'); 
    
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
          $usuario =  User::select('*')->where('id', $id)->get();
          return view('usuario.show')->with('usuario',$usuario);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $usuario = User::select('*')->where('id', $id)->get();
        return view('usuario.edit')->with('usuario', $usuario); 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $usuario = User::findorfail($id);
        $usuario->nombre = $request->nombre;
        $usuario->email = $request->email;
        $usuario->password = $request->password;
        $usuario->saveOrFail();
        return redirect()->route('usuario.show', $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $usuario = User::findorFail($id);
        $usuario->delete();
        return redirect()->route('usuario.index');   
    }

        public function buys(string $id) {
          /*  asi podria hacerse con eloquent (requiere dos foreachs)
          //en esta linea sacas un objeto de tipo reserva con los datos de usuario
           * $reserva =  User::with('Reserva')->findorfail($id);
           //aqui para cargar los datos de la reserva,llamas a la clase Reserva y te dice que te carge el metodo producto
           * $reserva->Reserva->load('Producto');
           //aqui pasas con la variable reservas + producto cargado
           *return view('usuario.buys')->with('reserva', $reserva);
           */ 
          
           $productos = User::join('reservas','reservas.id_user','users.id')->join('pedidos','pedidos.id_reserva','reservas.id')
           ->join('productos','productos.id','pedidos.id_producto')->where('users.id',$id)->get();
           return view('usuario.buys')->with('productos',$productos);
           
    }
}
