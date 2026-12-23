<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\UserController;


require __DIR__.'/auth.php';

Route::get('/', function () {
    return view('welcome');
});


//Route::get('/roster', [PersonajeController::class, 'index']); [No tiene uso]


Route::Resource('/producto', ProductoController::class)->except(['index']);

Route::Resource('/reserva', ReservaController::class);

// Gestión de usuarios: solo administradores
Route::Resource('/usuario', UserController::class);
    



//Rutas especificas

//como yo cree un metodo aparte para una funcion,el controlador de recursos por defecto no lo coge,entonces le cree su ruta aparte
Route::get('/usuario/compras/{id}',[UserController::class, 'buys'])->name('usuario.buys');
Route::post('/reserva/guardarAutorizado',[ReservaController::class, 'guardarAutorizado'])->name('reserva.guardarAutorizado');
Route::put('/reserva/cancelarReserva/{fecha}',[ReservaController::class, 'cancelarReserva'])->name('reserva.cancelarReserva');
Route::get('/usuario/historial/{id}',[UserController::class, 'historial'])->name('usuario.historial');

// Perfil individual: usuarios autenticados
Route::get('/usuario/{id}', [UserController::class, 'show']);


Route::patch('/usuarios/{usuario}/toggle-admin', [UserController::class, 'toggleAdmin'])->name('usuario.toggleAdmin');


// Y como yo queria cambiarles los nombres a algunas rutas puntualizo cuales [Marcos]
Route::get('/catálogo',[ProductoController::class, 'index'])->name('producto.index');

Route::get('/reservas',[ReservaController::class, 'index'])->name('reserva.index');

Route::get('/usuarios',[UserController::class, 'index'])->name('usuario.index');