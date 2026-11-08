<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function index()
    {
        return view('reportes', [
            'productos' => Producto::orderBy('codigo')->get(['id_producto', 'codigo', 'nombre']),
        ]);
    }

    public function producto(Request $r)
    {
        $id = $r->validate(['id_producto' => 'required|exists:producto,id_producto'])['id_producto'];
        $p = Producto::find($id);

        return Pdf::loadView('pdf.inventario', ['productos' => collect([$p]), 'titulo' => "Producto {$p->codigo}"])
                  ->stream("producto-{$p->codigo}.pdf");
    }

    public function inventario(Request $r)
    {
        $f = $r->validate(['desde' => 'required|date', 'hasta' => 'required|date|after_or_equal:desde']);

        $productos = Producto::whereBetween('fecha_registro', [$f['desde'], $f['hasta']])
                             ->orderBy('fecha_registro')->get();

        return Pdf::loadView('pdf.inventario', ['productos' => $productos, 'titulo' => "Inventario del {$f['desde']} al {$f['hasta']}"])
                  ->stream('inventario.pdf');
    }
}