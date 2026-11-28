@extends('layouts.panel')
@section('titulo', 'Orden')
@section('encabezado', 'Detalles de la reparación')
@section('contenido')
@php $caja = 'form-control dato d-flex align-items-center'; @endphp
<div class="row g-3 mb-4">
    <div class="col-md-6"><label class="form-label">No. orden</label><div class="{{ $caja }}">{{ $reparacion->id_orden }}</div></div>
    <div class="col-md-6"><label class="form-label">Estado</label><div class="{{ $caja }}">{{ $reparacion->estado }}</div></div>
    <div class="col-md-6"><label class="form-label">Cliente</label><div class="{{ $caja }}">{{ $reparacion->nombre_cliente }}</div></div>
    <div class="col-md-6"><label class="form-label">Teléfono</label><div class="{{ $caja }}">{{ $reparacion->telefono_cliente }}</div></div>
    <div class="col-12"><label class="form-label">Equipo</label><div class="{{ $caja }}">{{ $reparacion->modelo_equipo }}</div></div>
    <div class="col-12"><label class="form-label">Falla reportada</label><div class="{{ $caja }}">{{ $reparacion->falla_reportada }}</div></div>
    <div class="col-md-6"><label class="form-label">Costo estimado (Q)</label><div class="{{ $caja }}">{{ number_format($reparacion->costo_estimado, 2) }}</div></div>
    <div class="col-md-6"><label class="form-label">Costo final (Q)</label><div class="{{ $caja }}">{{ $reparacion->costo_final !== null ? number_format($reparacion->costo_final, 2) : '—' }}</div></div>
    <div class="col-md-6"><label class="form-label">Fecha de registro</label><div class="{{ $caja }}">{{ \Carbon\Carbon::parse($reparacion->fecha_ingreso)->format('d-m-Y') }}</div></div>
    <div class="col-md-6"><label class="form-label">Fecha de entrega</label><div class="{{ $caja }}">{{ $reparacion->fecha_entrega ? \Carbon\Carbon::parse($reparacion->fecha_entrega)->format('d-m-Y') : '—' }}</div></div>
</div>

<h5 class="fw-bold text-black">Repuestos utilizados</h5>
<ul class="list-group mb-4">
    @forelse ($reparacion->repuestos as $r)
        <li class="list-group-item d-flex justify-content-between">{{ $r->cantidad + 0 }} × {{ $r->descripcion }}<span>Q {{ number_format($r->cantidad * $r->precio_cobrado, 2) }}</span></li>
    @empty
        <li class="list-group-item text-muted">Sin repuestos utilizados</li>
    @endforelse
</ul>

<h4 class="text-end fw-bold text-black">Total en repuestos: Q {{ number_format($reparacion->total, 2) }}</h4>
<div class="text-end mt-3"><a href="{{ route('reparaciones.index') }}" class="btn btn-light">Volver</a></div>
@endsection