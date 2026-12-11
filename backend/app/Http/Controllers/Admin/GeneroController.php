<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GeneroRequest;
use App\Models\Genero;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GeneroController extends Controller
{
    public function index(): View
    {
        $generos = Genero::withCount('peliculas')->orderBy('nombre')->paginate(15);

        return view('admin.generos.index', compact('generos'));
    }

    public function create(): View
    {
        return view('admin.generos.create');
    }

    public function store(GeneroRequest $request): RedirectResponse
    {
        Genero::create($request->validated());

        return redirect()->route('admin.generos.index')
            ->with('exito', 'Género creado correctamente.');
    }

    public function edit(Genero $genero): View
    {
        return view('admin.generos.edit', compact('genero'));
    }

    public function update(GeneroRequest $request, Genero $genero): RedirectResponse
    {
        $genero->update($request->validated());

        return redirect()->route('admin.generos.index')
            ->with('exito', 'Género actualizado correctamente.');
    }
}