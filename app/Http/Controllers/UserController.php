<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;

use App\Http\Middleware\AdminMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;




class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
   
      return [
            new Middleware(
                AdminMiddleware::class,
                only: ['index', 'create', 'store', 'toggleAdmin']
                ),
            ];
    }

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
        $usuario->password = bcrypt($request->password);

        if ($request->hasFile('imagen')) {
            $usuario->imagen = $request->file('imagen')->store('usuarios', 'public');
        }

        $usuario->saveOrFail();

        return redirect()->route('usuario.index');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Buscamos el usuario cuyo perfil queremos mostrar
        $usuario = User::findOrFail($id);

        // Comprobamos los permisos
        if (!auth()->user()->admin && auth()->id() != $id) {
            return redirect()->route('producto.index');
        }

        return view('usuario.show')->with('usuario', $usuario);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
     
        $usuario = User::select('*')->where('id', $id)->get();
        return view('usuario.edit')->with('usuario', $usuario); 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {   

        $usuario = User::findOrFail($id);

        $usuario->name = $request->nombre;

        if ($request->hasFile('imagen')) {
            $usuario->imagen = $request->file('imagen')->store('imagenes', 'public');
        }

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

        if (!auth()->user()->admin && auth()->id() != $id) {
            return redirect()->route('producto.index');
        }

        $productos =  User::with('Reserva')->where('id', $id)->get()->unique('fecha');
        return view('usuario.buys')->with('productos',$productos);
        
    }

    public function toggleAdmin($id)
    {
        // Solo los administradores pueden cambiar roles
        abort_unless(auth()->user()->admin, 403);

        $usuario = User::findOrFail($id);


        $usuario->admin = !$usuario->admin;

        $usuario->save();

        return redirect()->route('usuario.index');
    }
    public function historial(string $id){
        
        /*  asi podria hacerse con eloquent (requiere dos foreachs)
        //en esta linea sacas un objeto de tipo reserva con los datos de usuario
        * $reserva =  User::with('Reserva')->findorfail($id);
        //aqui para cargar los datos de la reserva,llamas a la clase Reserva y te dice que te carge el metodo producto
        * $reserva->Reserva->load('Producto');
        //aqui pasas con la variable reservas + producto cargado
        *return view('usuario.buys')->with('reserva', $reserva);
        */ 

        if (!auth()->user()->admin && auth()->id() != $id) {
            return redirect()->route('producto.index');
        }
$productos = User::with([
    'Reserva' => function ($query) {
        $query->withTrashed();
    }
])->where('id', $id)->get()->unique('fecha');

return view('usuario.historial')->with('productos', $productos);
    }

}
