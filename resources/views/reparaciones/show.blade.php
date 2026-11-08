@extends('layouts.panel')
@section('titulo', 'Orden')
@section('contenido')
<div class="d-flex justify-content-between">
    <h4>Orden #{{ $reparacion->id_orden }}</h4>
    <a href="{{ route('reparaciones.index') }}" class="btn btn-light">Volver</a>
</div>

<dl class="row">
    @foreach (['nombre_cliente' => 'Cliente', 'telefono_cliente' => 'Teléfono', 'modelo_equipo' => 'Equipo',
               'falla_reportada' => 'Falla reportada', 'estado' => 'Estado', 'costo_estimado' => 'Costo estimado'] as $campo => $etiqueta)
        <dt class="col-sm-3">{{ $etiqueta }}</dt><dd class="col-sm-9">{{ $reparacion->$campo }}</dd>
    @endforeach
</dl>

<h6>Servicios aplicados</h6>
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

<h6>Repuestos utilizados</h6>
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

<h5 class="text-end">Total a pagar: Q {{ number_format($reparacion->total, 2) }}</h5>
@endsection