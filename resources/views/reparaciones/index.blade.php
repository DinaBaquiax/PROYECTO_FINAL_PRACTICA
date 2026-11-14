@extends('layouts.panel')
@section('titulo', 'Reparaciones')
@section('contenido')
<div class="d-flex justify-content-between mb-3">
    <h4>Reparaciones</h4>
    <a href="{{ route('reparaciones.create') }}" class="btn btn-primary">+ Nueva Orden</a>
</div>

<form id="filtros" action="{{ route('reparaciones.index') }}" class="row g-2 mb-3">
    <div class="col-12 col-md-6">
        <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar por orden o cliente..." autocomplete="off">
    </div>
    <div class="col-6 col-md-4">
        <select name="estado" class="form-select">
            <option value="">Todos los estados</option>
            @foreach (array_keys(\App\Models\Reparacion::ESTADOS) as $e)<option @selected(request('estado') == $e)>{{ $e }}</option>@endforeach
        </select>
    </div>
    <div class="col-6 col-md-2"><a href="{{ route('reparaciones.index') }}" class="btn btn-outline-secondary w-100">Limpiar</a></div>
</form>

<div id="lista">@include('reparaciones._lista')</div>
@endsection

@push('scripts')
<script>
var form = document.getElementById('filtros'), lista = document.getElementById('lista'), espera, pedido;

function buscar() {
  var url = form.action + '?' + new URLSearchParams(new FormData(form));
  if (pedido) pedido.abort();
  pedido = new AbortController();
  fetch(url, {headers: {'X-Requested-With': 'XMLHttpRequest'}, signal: pedido.signal})
    .then(function (r) { return r.text(); })
    .then(function (html) { lista.innerHTML = html; history.replaceState(null, '', url); })
    .catch(function () {});
}

['input', 'change'].forEach(function (evento) {
  form.addEventListener(evento, function () { clearTimeout(espera); espera = setTimeout(buscar, 250); });
});
form.addEventListener('submit', function (e) { e.preventDefault(); buscar(); });

document.addEventListener('change', function (e) {
  var casilla = e.target;
  if (!casilla.classList.contains('check-estado')) return;
  fetch(casilla.dataset.url, {
    method: 'PATCH',
    headers: {'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Content-Type': 'application/json', 'Accept': 'application/json'},
    body: JSON.stringify({estado: casilla.checked ? casilla.dataset.marcar : casilla.dataset.desmarcar})
  }).then(function () { buscar(); });
});
</script>
@endpush