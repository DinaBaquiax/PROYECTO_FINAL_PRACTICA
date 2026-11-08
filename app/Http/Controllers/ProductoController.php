<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductoController extends Controller
{
    private function reglas(): array
    {
        return [
            'nombre'        => 'required|max:100',
            'categoria'     => 'required|in:' . implode(',', array_keys(Producto::PREFIJOS)),
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta'  => 'required|numeric|gte:precio_compra',
            'stock'         => 'required|integer|min:0',
            'estado'        => 'sometimes|in:Activo,Inactivo',
        ];
    }

    private function codigos(): array
    {
        return collect(array_keys(Producto::PREFIJOS))
            ->mapWithKeys(fn ($c) => [$c => Producto::siguienteCodigo($c)])->all();
    }

    public function index(Request $r)
    {
        $productos = Producto::query()
            ->when($r->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('codigo', 'like', "%$v%")->orWhere('nombre', 'like', "%$v%")))
            ->when($r->categoria, fn ($q, $v) => $q->where('categoria', $v))
            ->when($r->estado !== 'Todos', fn ($q) => $q->where('estado', $r->estado ?? 'Activo'))
            ->orderBy('codigo')->paginate(10)->withQueryString();

        return view($r->ajax() ? 'productos._lista' : 'productos.index', compact('productos'));
    }

    public function create()
    {
        return view('productos.form', ['producto' => new Producto, 'codigos' => $this->codigos()]);
    }

    public function show(Producto $producto) { return view('productos.show', compact('producto')); }

    public function edit(Producto $producto)
    {
        return view('productos.form', [
            'producto' => $producto,
            'codigos'  => [$producto->categoria => $producto->codigo] + $this->codigos(),
        ]);
    }

    public function store(Request $r)
    {
        $datos = $r->validate($this->reglas());
        Producto::create($datos + ['codigo' => Producto::siguienteCodigo($datos['categoria']), 'fecha_registro' => today()]);

        return to_route('productos.index')->with('ok', 'Producto creado');
    }

    public function update(Request $r, Producto $producto)
    {
        $datos = $r->validate($this->reglas());

        if ($datos['categoria'] !== $producto->categoria) {
            $datos['codigo'] = Producto::siguienteCodigo($datos['categoria']);
        }

        $producto->update($datos);
        return to_route('productos.index')->with('ok', 'Producto actualizado');
    }

    public function destroy(Producto $producto)
    {
        if ($producto->estado === 'Activo') {
            $producto->update(['estado' => 'Inactivo']);
            return back()->with('ok', 'Producto desactivado');
        }

        if (DB::table('detalle_venta')->where('id_producto', $producto->id_producto)->exists()) {
            return back()->withErrors(['producto' => 'No se puede eliminar: el producto tiene ventas registradas']);
        }

        $producto->delete();
        return back()->with('ok', 'Producto eliminado');
    }
}