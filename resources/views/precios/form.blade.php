@extends('layouts.panel')
@section('titulo', 'Precio')
@section('encabezado', $precio->exists ? 'Editar precio' : 'Agregar precio')
@section('contenido')
<form method="POST" class="row g-3 formulario" action="{{ $precio->exists ? route('precios.update', $precio) : route('precios.store') }}">
    @csrf
    @if ($precio->exists) @method('PUT') @endif

    <x-campo name="tipo_servicio" label="Tipo de servicio" :opciones="\App\Models\PrecioServicio::TIPOS" :value="$precio->tipo_servicio" />
    <x-campo name="modelo_equipo" label="Modelo de equipo" :value="$precio->modelo_equipo" />
    <x-campo name="precio" label="Precio (Q)" type="number" :value="$precio->precio" />
    @if ($precio->exists)
        <x-campo name="estado" label="Estado" :opciones="['Activo', 'Inactivo']" :value="$precio->estado" />
    @endif

    <div class="col-12"><small class="text-muted">Para que la tarifa aplique a cualquier equipo, escribe en el modelo: Todos los modelos</small></div>

    <div class="col-12 text-end">
        <a href="{{ route('precios.index') }}" class="btn btn-light">Cancelar</a>
        <button class="btn btn-primary">Guardar</button>
    </div>
</form>
@endsection