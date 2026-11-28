@extends('layouts.panel')
@section('titulo', 'Reparaciones')
@section('contenido')
<div class="d-flex justify-content-between mb-3">
    <h4>Reparaciones</h4>
    <a href="{{ route('reparaciones.create') }}" class="btn btn-primary">+ Nueva Orden</a>
</div>

<form class="row g-2 mb-3">
    <div class="col-md-8"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar por no. orden o cliente..."></div>
    <div class="col-md-4">
        <select name="estado" class="form-select" onchange="this.form.submit()">
            <option value="">Todos los estados</option>
            @foreach (array_keys(\App\Models\Reparacion::ESTADOS) as $e)<option @selected(request('estado') == $e)>{{ $e }}</option>@endforeach
        </select>
    </div>
</form>

<div class="table-responsive">
<table class="table table-hover align-middle">
    <thead><tr><th>No. orden</th><th>Cliente</th><th>Equipo</th><th>Falla</th><th>Costo estimado</th><th>Estado</th><th></th></tr></thead>
    <tbody>
    @forelse ($reparaciones as $r)
        <tr>
            <td><span class="codigo">{{ $r->id_orden }}</span></td><td>{{ $r->nombre_cliente }}</td><td>{{ $r->modelo_equipo }}</td><td>{{ $r->falla_reportada }}</td>
            <td>Q {{ number_format($r->costo_estimado, 2) }}</td>
            <td><span class="badge text-bg-{{ \App\Models\Reparacion::ESTADOS[$r->estado] }}">{{ $r->estado }}</span></td>
            @include('partials.acciones', ['ruta' => 'reparaciones', 'm' => $r, 'msg' => '¿Está seguro de eliminar esta orden de reparación?'])
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Sin resultados</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $reparaciones->links() }}
@endsection