<?php

namespace App\Http\Controllers\Empleado;

use App\Http\Controllers\Controller;
use App\Models\Genero;
use App\Models\Pelicula;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    public function index(Request $request): View
    {
        $generoId = $request->integer('genero') ?: null;

        $peliculas = Pelicula::activas()
            ->delGenero($generoId)
            ->masRecientes()
            ->with('genero')
            ->paginate(12)
            ->withQueryString();

        return view('catalogo.index', [
            'peliculas' => $peliculas,
            'generos' => Genero::activos()->orderBy('nombre')->get(),
            'generoId' => $generoId,
            'rutaCatalogo' => 'empleado.catalogo',
        ]);
    }
}