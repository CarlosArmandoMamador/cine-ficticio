<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PeliculaRequest;
use App\Models\Genero;
use App\Models\Pelicula;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PeliculaController extends Controller
{
    public function index(): View
    {
        $peliculas = Pelicula::with('genero')->orderBy('titulo')->paginate(15);

        return view('admin.peliculas.index', compact('peliculas'));
    }

    public function create(): View
    {
        return view('admin.peliculas.create', [
            'generos' => Genero::activos()->orderBy('nombre')->get(),
        ]);
    }

    public function store(PeliculaRequest $request): RedirectResponse
    {
        Pelicula::create($request->validated());

        return redirect()->route('admin.peliculas.index')
            ->with('exito', 'Película creada correctamente.');
    }

    public function edit(Pelicula $pelicula): View
    {
        return view('admin.peliculas.edit', [
            'pelicula' => $pelicula,
            'generos' => Genero::activos()->orderBy('nombre')->get(),
        ]);
    }

    public function update(PeliculaRequest $request, Pelicula $pelicula): RedirectResponse
    {
        $pelicula->update($request->validated());

        return redirect()->route('admin.peliculas.index')
            ->with('exito', 'Película actualizada correctamente.');
    }
}