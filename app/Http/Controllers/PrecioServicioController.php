<?php

namespace App\Http\Controllers;

use App\Models\PrecioServicio;
use Illuminate\Http\Request;

class PrecioServicioController extends Controller
{
    private function reglas(): array
    {
        return [
            'tipo_servicio' => 'required|in:' . implode(',', PrecioServicio::TIPOS),
            'modelo_equipo' => 'required|max:100',
            'precio'        => 'required|numeric|min:0',
            'estado'        => 'sometimes|in:Activo,Inactivo',
        ];
    }

    public function index(Request $r)
    {
        $precios = PrecioServicio::query()
            ->when($r->tipo, fn ($q, $v) => $q->where('tipo_servicio', $v))
            ->when($r->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('modelo_equipo', 'like', "%$v%")->orWhere('tipo_servicio', 'like', "%$v%")))
            ->orderBy('tipo_servicio')->orderBy('modelo_equipo')->paginate(10)->withQueryString();

        return view($r->ajax() ? 'precios._lista' : 'precios.index', compact('precios'));
    }

    public function create() { return view('precios.form', ['precio' => new PrecioServicio]); }
    public function edit(PrecioServicio $precio) { return view('precios.form', compact('precio')); }

    public function store(Request $r)
    {
        PrecioServicio::create($r->validate($this->reglas()));
        return to_route('precios.index')->with('ok', 'Precio guardado');
    }

    public function update(Request $r, PrecioServicio $precio)
    {
        $precio->update($r->validate($this->reglas()));
        return to_route('precios.index')->with('ok', 'Precio actualizado');
    }

    public function destroy(PrecioServicio $precio)
    {
        $precio->update(['estado' => 'Inactivo']);
        return back()->with('ok', 'Precio desactivado');
    }
}