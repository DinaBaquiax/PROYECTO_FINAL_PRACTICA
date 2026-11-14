@extends('layouts.panel')
@section('titulo', 'Productos')
@section('contenido')
<div class="d-flex justify-content-between mb-3">
    <h4>Productos y Accesorios</h4>
    @if (auth()->user()->puede())
        <a href="{{ route('productos.create') }}" class="btn btn-primary">+ Nuevo Producto</a>
    @endif
</div>

<form id="filtros" action="{{ route('productos.index') }}" class="row g-2 mb-3">
    <div class="col-12 col-md-5">
        <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar por código o nombre" autocomplete="off">
    </div>
    <div class="col-6 col-md-3">
        <select name="categoria" class="form-select">
            <option value="">Todas las categorías</option>
            @foreach (array_keys(\App\Models\Producto::PREFIJOS) as $c)<option @selected(request('categoria') == $c)>{{ $c }}</option>@endforeach
        </select>
    </div>
    <div class="col-6 col-md-2">
        <select name="estado" class="form-select">
            @foreach (['Activo', 'Inactivo', 'Todos'] as $e)<option @selected(request('estado', 'Activo') == $e)>{{ $e }}</option>@endforeach
        </select>
    </div>
    <div class="col-12 col-md-2"><a href="{{ route('productos.index') }}" class="btn btn-outline-secondary w-100">Limpiar</a></div>
</form>

<div id="lista">@include('productos._lista')</div>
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