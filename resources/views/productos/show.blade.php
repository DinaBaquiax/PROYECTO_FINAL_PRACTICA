@extends('layouts.panel')
@section('titulo', 'Detalle')
@section('encabezado', 'Detalles del producto')
@section('contenido')
<div class="row g-3">
    <div class="col-md-6"><label class="form-label">Categoría</label><div class="form-control dato d-flex align-items-center gap-2">{{ $producto->categoria }}</div></div>
    <div class="col-md-6"><label class="form-label">Código</label><div class="form-control dato d-flex align-items-center gap-2">{{ $producto->codigo }}</div></div>
    <div class="col-12"><label class="form-label">Nombre</label><div class="form-control dato d-flex align-items-center gap-2">{{ $producto->nombre }}</div></div>
    <div class="col-md-6"><label class="form-label">Precio de compra (Q)</label><div class="form-control dato d-flex align-items-center gap-2">{{ number_format($producto->precio_compra, 2) }}</div></div>
    <div class="col-md-6"><label class="form-label">Precio de venta (Q)</label><div class="form-control dato d-flex align-items-center gap-2">{{ number_format($producto->precio_venta, 2) }}</div></div>
    <div class="col-md-6"><label class="form-label">Stock</label><div class="form-control dato d-flex align-items-center gap-2">{{ $producto->stock }}</div></div>
    <div class="col-md-6"><label class="form-label">Estado</label><div class="form-control dato d-flex align-items-center gap-2">{{ $producto->estado }}</div></div>
    <div class="col-md-6"><label class="form-label">Ganancia por unidad (Q)</label><div class="form-control dato d-flex align-items-center gap-2">{{ number_format($producto->precio_venta - $producto->precio_compra, 2) }}</div></div>
    <div class="col-md-6"><label class="form-label">Fecha de registro</label><div class="form-control dato d-flex align-items-center gap-2">{{ \Carbon\Carbon::parse($producto->fecha_registro)->format('d/m/Y') }}</div></div>
    <div class="col-12 text-end">
        <a href="{{ route('productos.index') }}" class="btn btn-light">Volver</a>
    </div>
</div>
@endsection