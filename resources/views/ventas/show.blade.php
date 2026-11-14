@extends('layouts.panel')
@section('titulo', 'Venta')
@section('encabezado', 'Venta #' . $venta->id_venta)
@section('contenido')
<div class="row g-3 mb-3">
    <div class="col-md-4"><label class="form-label">Fecha</label><div class="form-control dato d-flex align-items-center">{{ $venta->fecha_venta->format('d-m-Y') }}</div></div>
    <div class="col-md-4"><label class="form-label">Vendedor</label><div class="form-control dato d-flex align-items-center">{{ $venta->usuario->name }}</div></div>
    <div class="col-md-4"><label class="form-label">Método de pago</label><div class="form-control dato d-flex align-items-center">{{ $venta->metodo_pago }}</div></div>
</div>

<div class="table-responsive">
<table class="table align-middle">
    <thead><tr><th>Código</th><th>Producto</th><th>Cantidad</th><th>Precio</th><th class="text-end">Subtotal</th></tr></thead>
    <tbody>
    @foreach ($venta->productos as $p)
        <tr>
            <td><span class="codigo">{{ $p->codigo }}</span></td><td>{{ $p->nombre }}</td><td>{{ $p->pivot->cantidad }}</td>
            <td>Q {{ number_format($p->pivot->precio_unitario, 2) }}</td>
            <td class="text-end">Q {{ number_format($p->pivot->cantidad * $p->pivot->precio_unitario, 2) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>

<h4 class="text-end fw-bold text-black">Total: Q {{ number_format($venta->monto_total, 2) }}</h4>
<div class="text-end mt-3"><a href="{{ route('ventas.index') }}" class="btn btn-light">Volver</a></div>
@endsection