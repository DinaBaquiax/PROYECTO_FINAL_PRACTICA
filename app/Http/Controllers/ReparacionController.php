<?php

namespace App\Http\Controllers;

use App\Models\PrecioServicio;
use App\Models\Reparacion;
use Illuminate\Http\Request;

class ReparacionController extends Controller
{
    private function reglas(): array
    {
        return [
            'nombre_cliente'   => 'required|max:100',
            'telefono_cliente' => 'required|max:20',
            'dpi'              => 'nullable|digits:13',
            'modelo_equipo'    => 'required|max:100',
            'falla_reportada'  => 'required|max:255',
            'costo_estimado'   => 'required|numeric|min:0',
        ];
    }

    public function index(Request $r)
    {
        $reparaciones = Reparacion::query()
            ->when($r->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('id_orden', $v)->orWhere('nombre_cliente', 'like', "%$v%")))
            ->when($r->estado, fn ($q, $v) => $q->where('estado', $v))
            ->latest('id_orden')->paginate(10)->withQueryString();

        return view('reparaciones.index', compact('reparaciones'));
    }

    public function create() { return view('reparaciones.form', ['reparacion' => new Reparacion]); }
    public function edit(Reparacion $reparacion) { return view('reparaciones.form', compact('reparacion')); }

    public function store(Request $r)
    {
        Reparacion::create($r->validate($this->reglas()) + ['id_usuario' => auth()->id(), 'fecha_ingreso' => today()]);
        return to_route('reparaciones.index')->with('ok', 'Orden creada');
    }

    public function show(Reparacion $reparacion)
    {
        return view('reparaciones.show', [
            'reparacion' => $reparacion->load('detalles.precio', 'repuestos'),
            'precios'    => PrecioServicio::where('estado', 'Activo')
                                ->whereIn('modelo_equipo', [$reparacion->modelo_equipo, 'Todos los modelos'])->get(),
        ]);
    }

    public function update(Request $r, Reparacion $reparacion)
    {
        $datos = $r->validate($this->reglas() + [
            'estado'      => 'required|in:' . implode(',', array_keys(Reparacion::ESTADOS)),
            'costo_final' => 'nullable|required_if:estado,Reparado,Entregado|numeric|min:0',
        ]);

        if ($datos['estado'] === 'Entregado') {
            $datos['fecha_entrega'] = $reparacion->fecha_entrega ?? today();
        }

        $reparacion->update($datos);
        return to_route('reparaciones.index')->with('ok', 'Orden actualizada');
    }

    public function servicio(Request $r, Reparacion $reparacion)
    {
        $id = $r->validate(['id_precio' => 'required|exists:precio_servicio,id_precio'])['id_precio'];
        $reparacion->detalles()->create(['id_precio' => $id, 'precio_aplicado' => PrecioServicio::find($id)->precio]);
        return back()->with('ok', 'Servicio aplicado');
    }

    public function repuesto(Request $r, Reparacion $reparacion)
    {
        $reparacion->repuestos()->create($r->validate([
            'descripcion'    => 'required|max:100',
            'cantidad'       => 'required|numeric|min:0.01',
            'costo_unitario' => 'required|numeric|min:0',
            'precio_cobrado' => 'required|numeric|min:0',
        ]));
        return back()->with('ok', 'Repuesto agregado');
    }

    public function destroy(Reparacion $reparacion)
    {
        $reparacion->delete();
        return to_route('reparaciones.index')->with('ok', 'Orden eliminada');
    }
}