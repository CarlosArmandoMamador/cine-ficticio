<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EstadoRegistro;
use App\Enums\TipoSala;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SalaRequest;
use App\Models\Sala;
use App\Services\SalaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SalaController extends Controller
{
    public function __construct(private readonly SalaService $salas)
    {
    }

    public function index(): View
    {
        // La capacidad se calcula contando asientos activos (D-10 y D-43).
        $salas = Sala::withCount([
            'asientos as asientos_activos_count' => fn ($q) => $q->where('estado', EstadoRegistro::Activo->value),
        ])->orderBy('nombre')->paginate(15);

        return view('admin.salas.index', compact('salas'));
    }

    public function create(): View
    {
        return view('admin.salas.create', ['tipos' => TipoSala::cases()]);
    }

    public function store(SalaRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        $this->salas->crear(
            $datos['nombre'],
            TipoSala::from($datos['tipo']),
            (int) $datos['filas'],
            (int) $datos['asientos_por_fila'],
        );

        return redirect()->route('admin.salas.index')
            ->with('exito', 'Sala creada correctamente.');
    }

    public function edit(Sala $sala): View
    {
        return view('admin.salas.edit', ['sala' => $sala, 'tipos' => TipoSala::cases()]);
    }

    public function update(SalaRequest $request, Sala $sala): RedirectResponse
    {
        $datos = $request->validated();

        $this->salas->actualizar($sala, $datos['nombre'], TipoSala::from($datos['tipo']));

        return redirect()->route('admin.salas.index')
            ->with('exito', 'Sala actualizada correctamente.');
    }

    public function activar(Sala $sala): RedirectResponse
    {
        $this->salas->cambiarEstado($sala, EstadoRegistro::Activo);

        return redirect()->route('admin.salas.index')
            ->with('exito', 'Sala activada correctamente.');
    }

    public function desactivar(Sala $sala): RedirectResponse
    {
        $this->salas->cambiarEstado($sala, EstadoRegistro::Inactivo);

        return redirect()->route('admin.salas.index')
            ->with('exito', 'Sala desactivada correctamente.');
    }
}