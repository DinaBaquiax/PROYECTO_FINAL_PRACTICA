@extends('layouts.panel')
@section('titulo', 'Ventas')
@section('contenido')
<div class="d-flex justify-content-between mb-3">
    <h4>Ventas</h4>
    <a href="{{ route('ventas.create') }}" class="btn btn-primary">+ Nueva venta</a>
</div>

<form class="row g-2 mb-3">
    <div class="col-6 col-md-3"><input type="date" name="desde" value="{{ request('desde') }}" class="form-control"></div>
    <div class="col-6 col-md-3"><input type="date" name="hasta" value="{{ request('hasta') }}" class="form-control"></div>
    <div class="col-6 col-md-2"><button class="btn btn-outline-secondary w-100">Filtrar</button></div>
    <div class="col-6 col-md-2"><a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary w-100">Limpiar</a></div>
</form>

<div class="table-responsive">
<table class="table table-hover align-middle">
    <thead><tr><th>N.º</th><th>Fecha</th><th>Vendedor</th><th>Productos vendidos</th><th>Pago</th><th class="text-end">Total</th><th></th></tr></thead>
    <tbody>
    @forelse ($ventas as $v)
        <tr>
            <td><span class="codigo">{{ $v->id_venta }}</span></td>
            <td>{{ $v->fecha_venta->format('d-m-Y') }}</td>
            <td>{{ $v->usuario->name }}</td>
            <td>@foreach ($v->productos as $p)<div>{{ $p->pivot->cantidad }} × {{ $p->nombre }}</div>@endforeach</td>
            <td>{{ $v->metodo_pago }}</td>
            <td class="text-end">Q {{ number_format($v->monto_total, 2) }}</td>
            <td><a href="{{ route('ventas.show', $v) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a></td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Sin ventas</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $ventas->links() }}
@endsection