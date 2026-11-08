@extends('layouts.panel')
@section('titulo', 'Detalle')
@section('contenido')
@php
    $ganancia = $producto->precio_venta - $producto->precio_compra;
    $stock = $producto->stock == 0 ? ['danger', 'Agotado'] : ($producto->stock <= 5 ? ['warning', 'Stock bajo'] : ['success', 'Disponible']);
    $tiles = [
        ['Precio de compra',    'Q ' . number_format($producto->precio_compra, 2), 'cash-coin',      'secondary'],
        ['Precio de venta',     'Q ' . number_format($producto->precio_venta, 2),  'tag',            'primary'],
        ['Ganancia por unidad', 'Q ' . number_format($ganancia, 2),                'graph-up-arrow', 'success'],
        ['Stock',               $producto->stock . ' unidades',                    'box-seam',       $stock[0]],
        ['Categoría',           $producto->categoria,                              'grid',           'info'],
        ['Fecha de registro',   \Carbon\Carbon::parse($producto->fecha_registro)->format('d/m/Y'), 'calendar-event', 'secondary'],
    ];
@endphp

<div class="hero mb-4">
    <div>
        <span class="badge bg-light text-dark mb-2">{{ $producto->codigo }}</span>
        <h3 class="mb-2">{{ $producto->nombre }}</h3>
        <span class="badge text-bg-{{ $producto->estado == 'Activo' ? 'success' : 'secondary' }}">{{ $producto->estado }}</span>
        <span class="badge text-bg-{{ $stock[0] }}">{{ $stock[1] }}</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('productos.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Volver</a>
        <a href="{{ route('productos.edit', $producto) }}" class="btn btn-outline-light"><i class="bi bi-pencil"></i> Editar</a>
    </div>
</div>

<div class="row g-3">
    @foreach ($tiles as [$etiqueta, $valor, $icono, $color])
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="tile">
                <div class="icono bg-{{ $color }}-subtle text-{{ $color }}"><i class="bi bi-{{ $icono }}"></i></div>
                <div><small>{{ $etiqueta }}</small><strong>{{ $valor }}</strong></div>
            </div>
        </div>
    @endforeach
</div>
@endsection