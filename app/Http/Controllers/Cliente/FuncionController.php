<?php

namespace App\Http\Controllers\Cliente;

use App\Enums\EstadoRegistro;
use App\Http\Controllers\Controller;
use App\Models\Funcion;
use App\Models\Pelicula;
use Illuminate\View\View;

class FuncionController extends Controller
{
    public function index(Pelicula $pelicula): View
    {
        // Solo se consultan películas activas, igual que el catálogo (D-34, D-55).
        abort_unless($pelicula->estado === EstadoRegistro::Activo, 404);

        $funciones = Funcion::consultables()
            ->where('pelicula_id', $pelicula->id)
            ->with('sala')
            ->orderBy('fecha_hora_inicio')
            ->paginate(15);

        return view('catalogo.funciones', [
            'pelicula' => $pelicula->load('genero'),
            'funciones' => $funciones,
            'rutaCatalogo' => 'cliente.catalogo',
        ]);
    }
}