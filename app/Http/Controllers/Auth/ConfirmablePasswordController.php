<?php

//este es el controlador de confirm password,como veras no tiene misterio,es un show para mostrar cosas y un store para guardar
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
//aqui importas el controlador
use App\Http\Controllers\ReservaController;

class ConfirmablePasswordController extends Controller
{
    /**
     * Show the confirm password view.
     *
     * @return \Illuminate\View\View
     */
    //si recuerdas como era el show por defecto esto no tiene mucha perdida,si alguna vez no sabes que datos vas a pasar
    //siempre puedes poner un request que lo almacene todo y andando(menos protectivo o algo pero te sirve para ciertas cosas)
    public function show(Request $request)
    {
        //como tu has pasado a traves de la request,guardas en un array los datos de la request
        $newproducto = [$request->producto,$request->fecha,$request->direccion,$request->pago];
        
        //para guardar variables en session se puede hacer asi,funciona como un array asociativo o hashmap(clave,valor)
    session(['producto' => $newproducto]);


        return view('auth.confirm-password');
    }

    /**
     * Confirm the user's password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    public function store(Request $request)
    {
        //aqui recuperas la variable de sesion que guardamos antes porque la vamos a usar(le puse el mismo nomnbre solo para hacer referencia)
         $newproducto = session('producto');

        if (! Auth::guard('web')->validate([
            'email' => $request->user()->email,
            'password' => $request->password,
        ])) {//aqui habria que mostrar mensaje o algo asi que eso se puede hacer de varias formas que deberia recordar
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        //aqui para llamar a un metodo del controlador reserva digamos que cree como una nueva instancia del controlador reserva
        $reservaController = new ReservaController();
        //devuelve el resultado hacia el metodo para guardar la nueva reserva
        return $reservaController->guardarAutorizado($newproducto);
    }
}

