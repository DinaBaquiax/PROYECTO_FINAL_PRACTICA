@extends('layouts.panel')
@section('titulo', 'Venta')
@section('contenido')
<div class="d-flex justify-content-between">
    <h4>Venta #{{ $venta->id_venta }}</h4>
    <a href="{{ route('ventas.index') }}" class="btn btn-light">Volver</a>
</div>

<dl class="row">
    <dt class="col-sm-3">Fecha</dt><dd class="col-sm-9">{{ $venta->fecha_venta }}</dd>
    <dt class="col-sm-3">Vendedor</dt><dd class="col-sm-9">{{ $venta->usuario->name }}</dd>
    <dt class="col-sm-3">Método de pago</dt><dd class="col-sm-9">{{ $venta->metodo_pago }}</dd>
</dl>

<div class="table-responsive">
<table class="table align-middle">
    <thead><tr><th>Código</th><th>Producto</th><th>Cantidad</th><th>Precio</th><th class="text-end">Subtotal</th></tr></thead>
    <tbody>
    @foreach ($venta->productos as $p)
        <tr>
            <td>{{ $p->codigo }}</td><td>{{ $p->nombre }}</td><td>{{ $p->pivot->cantidad }}</td>
            <td>Q {{ number_format($p->pivot->precio_unitario, 2) }}</td>
            <td class="text-end">Q {{ number_format($p->pivot->cantidad * $p->pivot->precio_unitario, 2) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
<h5 class="text-end">Total: Q {{ number_format($venta->monto_total, 2) }}</h5>
@endsection