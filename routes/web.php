<?php

use App\Http\Controllers\Admin\AsientoController;
use App\Http\Controllers\Admin\FuncionController;
use App\Http\Controllers\Admin\GeneroController;
use App\Http\Controllers\Admin\PeliculaController;
use App\Http\Controllers\Admin\SalaController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegistroController;
use App\Http\Controllers\Cliente\CatalogoController as CatalogoClienteController;
use App\Http\Controllers\Cliente\FuncionController as FuncionClienteController;
use App\Http\Controllers\Empleado\CatalogoController as CatalogoEmpleadoController;
use App\Http\Controllers\Empleado\FuncionController as FuncionEmpleadoController;
use App\Http\Controllers\InicioController;
use Illuminate\Support\Facades\Route;

Route::get('/', InicioController::class)->name('inicio');

Route::middleware('guest')->group(function () {
    Route::get('/iniciar-sesion', [LoginController::class, 'mostrar'])->name('login');
    Route::post('/iniciar-sesion', [LoginController::class, 'autenticar']);

    Route::get('/registro', [RegistroController::class, 'mostrar'])->name('registro');
    Route::post('/registro', [RegistroController::class, 'registrar'])->middleware('throttle:10,1');
});

Route::post('/cerrar-sesion', [LoginController::class, 'cerrarSesion'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'rol:cliente'])->prefix('cliente')->name('cliente.')->group(function () {
    Route::view('/', 'cliente.inicio')->name('inicio');
    Route::get('/catalogo', [CatalogoClienteController::class, 'index'])->name('catalogo');
    Route::get('/peliculas/{pelicula}/funciones', [FuncionClienteController::class, 'index'])->name('funciones');
});

Route::middleware(['auth', 'rol:empleado'])->prefix('empleado')->name('empleado.')->group(function () {
    Route::view('/', 'empleado.inicio')->name('inicio');
    Route::get('/catalogo', [CatalogoEmpleadoController::class, 'index'])->name('catalogo');
        Route::get('/peliculas/{pelicula}/funciones', [FuncionEmpleadoController::class, 'index'])->name('funciones');
});

Route::middleware(['auth', 'rol:administrador'])->prefix('admin')->name('admin.')->group(function () {
    Route::view('/', 'admin.inicio')->name('inicio');

    Route::resource('generos', GeneroController::class)
        ->parameters(['generos' => 'genero'])
        ->except(['show', 'destroy']);

    Route::resource('peliculas', PeliculaController::class)
        ->parameters(['peliculas' => 'pelicula'])
        ->except(['show', 'destroy']);

    Route::resource('salas', SalaController::class)
        ->parameters(['salas' => 'sala'])
        ->except(['show', 'destroy']);

    Route::patch('salas/{sala}/activar', [SalaController::class, 'activar'])->name('salas.activar');
    Route::patch('salas/{sala}/desactivar', [SalaController::class, 'desactivar'])->name('salas.desactivar');

    Route::resource('salas.asientos', AsientoController::class)
        ->parameters(['salas' => 'sala', 'asientos' => 'asiento'])
        ->only(['index', 'edit', 'update'])
        ->scoped();

    Route::resource('funciones', FuncionController::class)
        ->parameters(['funciones' => 'funcion'])
        ->except(['show', 'destroy']);

    Route::patch('funciones/{funcion}/cancelar', [FuncionController::class, 'cancelar'])->name('funciones.cancelar');

    Route::resource('usuarios', UsuarioController::class)
        ->parameters(['usuarios' => 'usuario'])
        ->except(['show', 'destroy']);

    Route::patch('usuarios/{usuario}/activar', [UsuarioController::class, 'activar'])->name('usuarios.activar');
    Route::patch('usuarios/{usuario}/desactivar', [UsuarioController::class, 'desactivar'])->name('usuarios.desactivar');
    Route::get('usuarios/{usuario}/password', [UsuarioController::class, 'editarPassword'])->name('usuarios.password.edit');
    Route::put('usuarios/{usuario}/password', [UsuarioController::class, 'actualizarPassword'])->name('usuarios.password.update');
});