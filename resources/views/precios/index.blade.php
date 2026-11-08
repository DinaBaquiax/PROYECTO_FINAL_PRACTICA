@extends('layouts.panel')
@section('titulo', 'Precios')
@section('contenido')
<div class="d-flex justify-content-between mb-3">
    <h4>Precios de servicios</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPrecio"
            data-url="{{ route('precios.store') }}" data-metodo="POST">+ Agregar precio</button>
</div>

<form class="row g-2 mb-3">
    <div class="col-md-6"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Ej. Samsung A14"></div>
    <div class="col-md-4">
        <select name="tipo" class="form-select" onchange="this.form.submit()">
            <option value="">Todos los servicios</option>
            @foreach (\App\Models\PrecioServicio::TIPOS as $t)<option @selected(request('tipo') == $t)>{{ $t }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Buscar</button></div>
</form>

<div class="table-responsive">
<table class="table align-middle">
    <thead><tr><th>Servicio</th><th>Modelo de equipo</th><th>Precio</th><th>Estado</th><th></th></tr></thead>
    <tbody>
    @forelse ($precios as $p)
        <tr>
            <td>{{ $p->tipo_servicio }}</td><td>{{ $p->modelo_equipo }}</td><td>Q {{ number_format($p->precio, 2) }}</td>
            <td><span class="badge text-bg-{{ $p->estado == 'Activo' ? 'success' : 'secondary' }}">{{ $p->estado }}</span></td>
            <td class="text-nowrap">
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalPrecio"
                        data-url="{{ route('precios.update', $p) }}" data-metodo="PUT" data-datos="{{ $p->toJson() }}"><i class="bi bi-pencil"></i></button>
                <form method="POST" action="{{ route('precios.destroy', $p) }}" data-confirmar="¿Está seguro de eliminar este precio?" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted">Sin resultados</td></tr>
    @endforelse
    </tbody>
</table>
</div>

<div class="modal fade" id="modalPrecio" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" class="modal-content">
      @csrf <input type="hidden" name="_method" value="POST">
      <div class="modal-header">
        <h6 class="modal-title">Tarifa de servicio</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body row g-3">
        <x-campo ancho="col-12" name="tipo_servicio" label="Tipo de servicio" :opciones="\App\Models\PrecioServicio::TIPOS" />
        <x-campo name="modelo_equipo" label="Modelo de equipo" />
        <x-campo name="precio" label="Precio (Q)" type="number" />
        <x-campo ancho="col-12" name="estado" label="Estado" :opciones="['Activo', 'Inactivo']" />
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn btn-primary">Guardar</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
var modal = document.getElementById('modalPrecio');
modal.addEventListener('show.bs.modal', function (e) {
  var boton = e.relatedTarget, f = modal.querySelector('form');
  var d = boton.dataset.datos ? JSON.parse(boton.dataset.datos) : {estado: 'Activo'};
  f.action = boton.dataset.url;
  f.elements._method.value = boton.dataset.metodo;
  ['tipo_servicio', 'modelo_equipo', 'precio', 'estado'].forEach(function (n) { f.elements[n].value = d[n] || ''; });
});
</script>
@endpush