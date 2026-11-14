@extends('layouts.panel')
@section('titulo', 'Nueva venta')
@section('encabezado', 'Nueva venta')
@section('contenido')
<form method="POST" action="{{ route('ventas.store') }}" class="row g-3 formulario">
    @csrf
    <x-campo name="metodo_pago" label="Método de pago" :opciones="\App\Http\Controllers\VentaController::PAGOS" />
    <div class="col-md-6">
        <label class="form-label">Total (Q)</label>
        <input id="total" class="form-control" value="0.00" readonly>
    </div>

    <div class="col-12 d-flex justify-content-between align-items-center">
        <label class="form-label fw-bold mb-0">Productos</label>
        <button type="button" id="agregar" class="btn btn-light btn-sm">+ Agregar producto</button>
    </div>

    <div class="col-12 d-none d-md-block">
        <div class="row g-2">
            <div class="col-md-6"><label class="form-label mb-0">Producto</label></div>
            <div class="col-md-3"><label class="form-label mb-0">Cantidad</label></div>
            <div class="col-md-2"><label class="form-label mb-0">Subtotal (Q)</label></div>
        </div>
    </div>

    <div id="lineas" class="col-12 d-flex flex-column gap-2"></div>

    <div class="col-12 text-end">
        <a href="{{ route('ventas.index') }}" class="btn btn-light">Cancelar</a>
        <button class="btn btn-primary">Registrar venta</button>
    </div>
</form>

<template id="plantilla">
    <div class="row g-2 linea align-items-center">
        <div class="col-12 col-md-6">
            <select name="producto[]" class="form-select producto" required>
                <option value="">Selecciona un producto</option>
                @foreach ($productos as $p)
                    <option value="{{ $p->id_producto }}" data-precio="{{ $p->precio_venta }}" data-stock="{{ $p->stock }}">
                        {{ $p->codigo }} · {{ $p->nombre }} (stock {{ $p->stock }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-5 col-md-3"><input type="number" name="cantidad[]" min="1" value="1" inputmode="numeric" class="form-control cantidad" required></div>
        <div class="col-5 col-md-2"><input class="form-control subtotal" value="0.00" readonly></div>
        <div class="col-2 col-md-1 text-end"><button type="button" class="btn btn-light quitar" aria-label="Quitar producto"><i class="bi bi-trash"></i></button></div>
    </div>
</template>
@endsection

@push('scripts')
<script>
var lineas = document.getElementById('lineas'), plantilla = document.getElementById('plantilla');

function agregar() { lineas.appendChild(plantilla.content.cloneNode(true)); }

function calcular() {
  var total = 0;
  lineas.querySelectorAll('.linea').forEach(function (l) {
    var opcion = l.querySelector('.producto').selectedOptions[0], cantidad = l.querySelector('.cantidad');
    if (opcion.dataset.stock) cantidad.max = opcion.dataset.stock;
    var subtotal = Number(opcion.dataset.precio || 0) * (Number(cantidad.value) || 0);
    l.querySelector('.subtotal').value = subtotal.toFixed(2);
    total += subtotal;
  });
  document.getElementById('total').value = total.toFixed(2);
}

['input', 'change'].forEach(function (evento) {
  document.addEventListener(evento, function (e) { if (e.target.closest('#lineas')) calcular(); });
});

document.addEventListener('click', function (e) {
  if (e.target.closest('#agregar')) agregar();
  var quitar = e.target.closest('.quitar');
  if (quitar && lineas.children.length > 1) { quitar.closest('.linea').remove(); calcular(); }
});

var productos = @json(old('producto', [])), cantidades = @json(old('cantidad', []));
if (productos.length) {
  productos.forEach(function (id, i) {
    agregar();
    var l = lineas.lastElementChild;
    l.querySelector('.producto').value = id;
    l.querySelector('.cantidad').value = cantidades[i];
  });
} else { agregar(); }
calcular();
</script>
@endpush