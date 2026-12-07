<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EstadoRegistro;
use App\Enums\TipoAsiento;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AsientoRequest;
use App\Models\Asiento;
use App\Models\Sala;
use App\Services\SalaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AsientoController extends Controller
{
    public function __construct(private readonly SalaService $salas)
    {
    }

    public function index(Sala $sala): View
    {
        // Agrupados por fila para dibujar el mapa en cuadrícula (D-42 B).
        $filas = $sala->asientos()
            ->orderBy('fila')
            ->orderBy('numero')
            ->get()
            ->groupBy('fila');

        return view('admin.salas.asientos.index', compact('sala', 'filas'));
    }

    public function edit(Sala $sala, Asiento $asiento): View
    {
        return view('admin.salas.asientos.edit', [
            'sala' => $sala,
            'asiento' => $asiento,
            'tipos' => TipoAsiento::cases(),
            'estados' => EstadoRegistro::cases(),
        ]);
    }

    public function update(AsientoRequest $request, Sala $sala, Asiento $asiento): RedirectResponse
    {
        $datos = $request->validated();

        $this->salas->actualizarAsiento(
            $asiento,
            TipoAsiento::from($datos['tipo']),
            EstadoRegistro::from($datos['estado']),
        );

        return redirect()->route('admin.salas.asientos.index', $sala)
            ->with('exito', 'Asiento '.$asiento->codigo().' actualizado correctamente.');
    }
}