@extends('layouts.panel')
@section('titulo', 'Orden')
@section('encabezado', 'Orden #' . $reparacion->id_orden)
@section('contenido')
@php $caja = 'form-control dato d-flex align-items-center'; @endphp
<div class="row g-3 mb-4">
    <div class="col-md-6"><label class="form-label">Cliente</label><div class="{{ $caja }}">{{ $reparacion->nombre_cliente }}</div></div>
    <div class="col-md-6"><label class="form-label">Teléfono</label><div class="{{ $caja }}">{{ $reparacion->telefono_cliente }}</div></div>
    <div class="col-md-6"><label class="form-label">Equipo</label><div class="{{ $caja }}">{{ $reparacion->modelo_equipo }}</div></div>
    <div class="col-md-6"><label class="form-label">Estado</label><div class="{{ $caja }}">{{ $reparacion->estado }}</div></div>
    <div class="col-12"><label class="form-label">Falla reportada</label><div class="{{ $caja }}">{{ $reparacion->falla_reportada }}</div></div>
    <div class="col-md-6"><label class="form-label">Costo estimado (Q)</label><div class="{{ $caja }}">{{ number_format($reparacion->costo_estimado, 2) }}</div></div>
    <div class="col-md-6"><label class="form-label">Costo final (Q)</label><div class="{{ $caja }}">{{ $reparacion->costo_final !== null ? number_format($reparacion->costo_final, 2) : '—' }}</div></div>
    <div class="col-md-6"><label class="form-label">Registro</label><div class="{{ $caja }}">{{ $reparacion->fecha_ingreso->format('d-m-Y H:i') }}</div></div>
    <div class="col-md-6"><label class="form-label">Entrega</label><div class="{{ $caja }}">{{ $reparacion->fecha_entrega?->format('d-m-Y H:i') ?? '—' }}</div></div>
</div>

<div class="formulario">
    <h5 class="fw-bold text-black">Servicios aplicados</h5>
    <form method="POST" action="{{ route('reparaciones.servicio', $reparacion) }}" class="input-group mb-2">
        @csrf
        <select name="id_precio" class="form-select">
            @foreach ($precios as $p)<option value="{{ $p->id_precio }}">{{ $p->tipo_servicio }} · {{ $p->modelo_equipo }} · Q {{ $p->precio }}</option>@endforeach
        </select>
        <button class="btn btn-primary">Aplicar</button>
    </form>
    <ul class="list-group mb-4">
        @foreach ($reparacion->detalles as $d)
            <li class="list-group-item d-flex justify-content-between">{{ $d->precio->tipo_servicio }}<span>Q {{ number_format($d->precio_aplicado, 2) }}</span></li>
        @endforeach
    </ul>

    <h5 class="fw-bold text-black">Repuestos utilizados</h5>
    <form method="POST" action="{{ route('reparaciones.repuesto', $reparacion) }}" class="row g-2 mb-2">
        @csrf
        <div class="col-12 col-md-4"><input name="descripcion" class="form-control" placeholder="Descripción" required></div>
        <div class="col-4 col-md-2"><input name="cantidad" type="number" step="any" class="form-control" placeholder="Cant." required></div>
        <div class="col-4 col-md-2"><input name="costo_unitario" type="number" step="any" class="form-control" placeholder="Costo" required></div>
        <div class="col-4 col-md-2"><input name="precio_cobrado" type="number" step="any" class="form-control" placeholder="Cobro" required></div>
        <div class="col-12 col-md-2"><button class="btn btn-primary w-100">Agregar</button></div>
    </form>
    <ul class="list-group mb-3">
        @foreach ($reparacion->repuestos as $r)
            <li class="list-group-item d-flex justify-content-between">{{ $r->cantidad + 0 }} × {{ $r->descripcion }}<span>Q {{ number_format($r->cantidad * $r->precio_cobrado, 2) }}</span></li>
        @endforeach
    </ul>
</div>

<h4 class="text-end fw-bold text-black">Total a pagar: Q {{ number_format($reparacion->total, 2) }}</h4>
<div class="text-end mt-3"><a href="{{ route('reparaciones.index') }}" class="btn btn-light">Volver</a></div>
@endsection