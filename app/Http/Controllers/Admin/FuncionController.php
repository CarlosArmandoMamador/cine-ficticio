<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FuncionRequest;
use App\Models\Funcion;
use App\Models\Pelicula;
use App\Models\Sala;
use App\Services\FuncionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FuncionController extends Controller
{
    public function __construct(
        private readonly FuncionService $funciones,
    ) {
    }

    public function index(Request $request): View
    {
        $periodo = $request->query('periodo', 'proximas');

        if (! in_array($periodo, ['proximas', 'pasadas', 'todas'], true)) {
            $periodo = 'proximas';
        }

        $consulta = Funcion::with(['pelicula', 'sala']);

        if ($periodo === 'proximas') {
            // Incluye las que están en curso (todavía no terminan).
            $consulta->where('fecha_hora_fin', '>', now())->orderBy('fecha_hora_inicio');
        } elseif ($periodo === 'pasadas') {
            $consulta->where('fecha_hora_fin', '<=', now())->orderByDesc('fecha_hora_inicio');
        } else {
            $consulta->orderByDesc('fecha_hora_inicio');
        }

        return view('admin.funciones.index', [
            'funciones' => $consulta->paginate(15)->withQueryString(),
            'periodo' => $periodo,
        ]);
    }

    public function create(): View
    {
        return view('admin.funciones.create', $this->datosFormulario());
    }

    public function store(FuncionRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        $this->funciones->crear(
            (int) $datos['pelicula_id'],
            (int) $datos['sala_id'],
            $request->inicio(),
            (string) $datos['precio'],
        );

        return redirect()->route('admin.funciones.index')
            ->with('exito', 'Función programada correctamente.');
    }

    public function edit(Funcion $funcion): View|RedirectResponse
    {
        // Aviso amable; la regla real vive en FuncionService.
        if (! $funcion->esModificable()) {
            return redirect()->route('admin.funciones.index')
                ->with('error', 'Solo se pueden editar funciones programadas que aún no han iniciado.');
        }

        return view('admin.funciones.edit', ['funcion' => $funcion] + $this->datosFormulario($funcion));
    }

    public function update(FuncionRequest $request, Funcion $funcion): RedirectResponse
    {
        $datos = $request->validated();

        $this->funciones->actualizar(
            $funcion,
            (int) $datos['pelicula_id'],
            (int) $datos['sala_id'],
            $request->inicio(),
            (string) $datos['precio'],
        );

        return redirect()->route('admin.funciones.index')
            ->with('exito', 'Función actualizada correctamente.');
    }

    public function cancelar(Funcion $funcion): RedirectResponse
    {
        $this->funciones->cancelar($funcion);

        return redirect()->route('admin.funciones.index')
            ->with('exito', 'Función cancelada correctamente.');
    }

    /**
     * Películas y salas activas para los selectores. Al editar se incluye también
     * la actual, por si quedó inactiva, para que el formulario la muestre.
     *
     * @return array{peliculas: \Illuminate\Support\Collection, salas: \Illuminate\Support\Collection}
     */
    private function datosFormulario(?Funcion $funcion = null): array
    {
        $peliculas = Pelicula::activas();
        $salas = Sala::activas();

        if ($funcion) {
            $peliculas->orWhere('id', $funcion->pelicula_id);
            $salas->orWhere('id', $funcion->sala_id);
        }

        return [
            'peliculas' => $peliculas->orderBy('titulo')->get(),
            'salas' => $salas->orderBy('nombre')->get(),
        ];
    }
}