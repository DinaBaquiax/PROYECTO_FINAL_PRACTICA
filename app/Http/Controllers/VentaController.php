<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VentaController extends Controller
{
    const PAGOS = ['Efectivo', 'Tarjeta', 'Transferencia'];

    public function index(Request $r)
    {
        $ventas = Venta::with('usuario')
            ->when($r->desde, fn ($q, $v) => $q->where('fecha_venta', '>=', $v))
            ->when($r->hasta, fn ($q, $v) => $q->where('fecha_venta', '<=', $v))
            ->latest('id_venta')->paginate(10)->withQueryString();

        return view('ventas.index', compact('ventas'));
    }

    public function create()
    {
        return view('ventas.create', [
            'productos' => Producto::where('estado', 'Activo')->where('stock', '>', 0)->orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $r)
    {
        $datos = $r->validate([
            'metodo_pago' => 'required|in:' . implode(',', self::PAGOS),
            'items'       => 'required|array',
            'items.*'     => 'nullable|integer|min:0',
        ]);

        $cantidades = collect($datos['items'])->filter(fn ($n) => $n > 0);
        if ($cantidades->isEmpty()) {
            throw ValidationException::withMessages(['items' => 'Agrega al menos un producto']);
        }

        $venta = DB::transaction(function () use ($datos, $cantidades) {
            $productos = Producto::whereIn('id_producto', $cantidades->keys())->lockForUpdate()->get()->keyBy('id_producto');
            $total = 0;
            $detalle = [];

            foreach ($cantidades as $id => $n) {
                $p = $productos[$id] ?? null;
                if (! $p || $p->estado !== 'Activo' || $p->stock < $n) {
                    throw ValidationException::withMessages(['items' => 'Producto no disponible o sin stock suficiente: ' . ($p->nombre ?? "#$id")]);
                }
                $p->decrement('stock', $n);
                $detalle[$id] = ['cantidad' => $n, 'precio_unitario' => $p->precio_venta];
                $total += $n * $p->precio_venta;
            }

            $venta = Venta::create([
                'id_usuario'  => auth()->id(),
                'fecha_venta' => today(),
                'metodo_pago' => $datos['metodo_pago'],
                'monto_total' => $total,
            ]);
            $venta->productos()->attach($detalle);

            return $venta;
        });

        return to_route('ventas.show', $venta)->with('ok', 'Venta registrada');
    }

    public function show(Venta $venta)
    {
        return view('ventas.show', ['venta' => $venta->load('productos', 'usuario')]);
    }
}