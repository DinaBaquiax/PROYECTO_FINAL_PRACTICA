@extends('layouts.panel')
@section('titulo', 'Orden')
@section('encabezado', $reparacion->exists ? 'Editar orden de reparación' : 'Crear nueva orden de reparación')
@section('contenido')
@php $col = $reparacion->exists ? 'col-md-4' : 'col-md-6'; @endphp
<form method="POST" class="row g-3 formulario" action="{{ $reparacion->exists ? route('reparaciones.update', $reparacion) : route('reparaciones.store') }}">
    @csrf
    @if ($reparacion->exists) @method('PUT') @endif
    <x-campo name="nombre_cliente" label="Nombre del cliente" :value="$reparacion->nombre_cliente" />
    <x-campo name="telefono_cliente" label="Teléfono del cliente" type="tel" :value="$reparacion->telefono_cliente" />
    <x-campo name="modelo_equipo" label="Modelo del equipo" :value="$reparacion->modelo_equipo" />
    <x-campo name="dpi" label="DPI (opcional)" type="tel" :value="$reparacion->dpi" />
    <x-campo name="falla_reportada" label="Falla reportada" ancho="col-12" :value="$reparacion->falla_reportada" />
    <x-campo name="costo_estimado" label="Costo estimado (Q)" type="number" :ancho="$col" :value="$reparacion->costo_estimado" />
    @if ($reparacion->exists)
        <x-campo name="costo_final" label="Costo final (Q)" type="number" :ancho="$col" :value="$reparacion->costo_final" />
        <x-campo name="estado" label="Estado" :ancho="$col" :opciones="array_keys(\App\Models\Reparacion::ESTADOS)" :value="$reparacion->estado" />
    @endif
    <div class="col-12 text-end">
        <a href="{{ route('reparaciones.index') }}" class="btn btn-light">Cancelar</a>
        <button class="btn btn-primary">Guardar</button>
    </div>
</form>

@if ($reparacion->exists)
<div class="formulario mt-4 pt-4 border-top">
    <p class="text-muted small">Los repuestos se guardan al instante. Guarda primero los cambios de arriba.</p>

    <h5 class="fw-bold text-black">Repuestos utilizados</h5>
    <form method="POST" action="{{ route('reparaciones.repuesto', $reparacion) }}" class="row g-3 mb-3">
        @csrf
        <x-campo name="descripcion" label="Descripción" ancho="col-12" />
        <x-campo name="cantidad" label="Cantidad" type="number" ancho="col-md-4" />
        <x-campo name="costo_unitario" label="Costo unitario (Q)" type="number" ancho="col-md-4" />
        <x-campo name="precio_cobrado" label="Precio cobrado (Q)" type="number" ancho="col-md-4" />
        <div class="col-12 text-end"><button class="btn btn-primary">Agregar repuesto</button></div>
    </form>

    <ul class="list-group mb-3">
        @forelse ($reparacion->repuestos as $r)
            <li class="list-group-item d-flex justify-content-between">{{ $r->cantidad + 0 }} × {{ $r->descripcion }}<span>Q {{ number_format($r->cantidad * $r->precio_cobrado, 2) }}</span></li>
        @empty
            <li class="list-group-item text-muted">Sin repuestos utilizados</li>
        @endforelse
    </ul>
    <h4 class="text-end fw-bold text-black">Total en repuestos: Q {{ number_format($reparacion->total, 2) }}</h4>
</div>
@endif
@endsection