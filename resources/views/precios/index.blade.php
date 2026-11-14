@extends('layouts.panel')
@section('titulo', 'Precios')
@section('contenido')
<div class="d-flex justify-content-between mb-3">
    <h4>Precios de servicios</h4>
    @if (auth()->user()->puede('Tecnico'))
        <a href="{{ route('precios.create') }}" class="btn btn-primary">+ Agregar precio</a>
    @endif
</div>

<form id="filtros" action="{{ route('precios.index') }}" class="row g-2 mb-3">
    <div class="col-12 col-md-5">
        <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar por servicio o modelo. Ej. Samsung A14" autocomplete="off">
    </div>
    <div class="col-6 col-md-4">
        <select name="tipo" class="form-select">
            <option value="">Todos los servicios</option>
            @foreach (\App\Models\PrecioServicio::TIPOS as $t)<option @selected(request('tipo') == $t)>{{ $t }}</option>@endforeach
        </select>
    </div>
    <div class="col-6 col-md-3"><a href="{{ route('precios.index') }}" class="btn btn-outline-secondary w-100">Limpiar</a></div>
</form>

<div id="lista">@include('precios._lista')</div>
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
</script>
@endpush