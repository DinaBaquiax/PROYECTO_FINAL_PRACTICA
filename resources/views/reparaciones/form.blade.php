@extends('layouts.panel')
@section('titulo', 'Orden')
@section('contenido')
<h4>{{ $reparacion->exists ? 'Editar' : 'Crear nueva' }} orden de reparación</h4>
<form method="POST" class="row g-3" action="{{ $reparacion->exists ? route('reparaciones.update', $reparacion) : route('reparaciones.store') }}">
    @csrf
    @if ($reparacion->exists) @method('PUT') @endif
    <x-campo name="nombre_cliente" label="Nombre del cliente" :value="$reparacion->nombre_cliente" />
    <x-campo name="telefono_cliente" label="Teléfono del cliente" type="tel" :value="$reparacion->telefono_cliente" />
    <x-campo name="modelo_equipo" label="Modelo del equipo" :value="$reparacion->modelo_equipo" />
    <x-campo name="dpi" label="DPI (opcional)" type="tel" :value="$reparacion->dpi" />
    <x-campo name="falla_reportada" label="Falla reportada" ancho="col-12" :value="$reparacion->falla_reportada" />
    <x-campo name="costo_estimado" label="Costo estimado (Q)" type="number" :value="$reparacion->costo_estimado" />
    @if ($reparacion->exists)
        <x-campo name="costo_final" label="Costo final (Q)" type="number" :value="$reparacion->costo_final" />
        <x-campo name="estado" label="Estado" :opciones="array_keys(\App\Models\Reparacion::ESTADOS)" :value="$reparacion->estado" />
    @endif
    <div class="col-12 text-end">
        <a href="{{ route('reparaciones.index') }}" class="btn btn-light">Cancelar</a>
        <button class="btn btn-primary">Guardar</button>
    </div>
</form>
@endsection