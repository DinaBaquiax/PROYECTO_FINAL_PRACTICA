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
            'estado'        => 'required|in:Activo,Inactivo',
        ];
    }

    public function index(Request $r)
    {
        $precios = PrecioServicio::query()
            ->when($r->tipo, fn ($q, $v) => $q->where('tipo_servicio', $v))
            ->when($r->q, fn ($q, $v) => $q->where('modelo_equipo', 'like', "%$v%"))
            ->orderBy('tipo_servicio')->get();

        return view('precios.index', compact('precios'));
    }

    public function store(Request $r)
    {
        PrecioServicio::create($r->validate($this->reglas()));
        return back()->with('ok', 'Precio guardado');
    }

    public function update(Request $r, PrecioServicio $precio)
    {
        $precio->update($r->validate($this->reglas()));
        return back()->with('ok', 'Precio actualizado');
    }

    public function destroy(PrecioServicio $precio)
    {
        $precio->update(['estado' => 'Inactivo']);
        return back()->with('ok', 'Precio desactivado');
    }
}