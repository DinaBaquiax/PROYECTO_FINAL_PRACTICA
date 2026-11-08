@extends('layouts.panel')
@section('titulo', 'Nueva venta')
@section('contenido')
<h4>Nueva venta</h4>
<form method="POST" action="{{ route('ventas.store') }}">
    @csrf
    <input id="buscar" class="form-control mb-3" placeholder="Buscar producto por código o nombre">

    <div class="table-responsive">
    <table class="table align-middle" id="tabla">
        <thead><tr><th>Código</th><th>Producto</th><th>Precio</th><th>Stock</th><th style="width:110px">Cantidad</th></tr></thead>
        <tbody>
        @foreach ($productos as $p)
            <tr data-precio="{{ $p->precio_venta }}">
                <td>{{ $p->codigo }}</td><td>{{ $p->nombre }}</td>
                <td>Q {{ number_format($p->precio_venta, 2) }}</td><td>{{ $p->stock }}</td>
                <td><input type="number" name="items[{{ $p->id_producto }}]" min="0" max="{{ $p->stock }}" value="0" inputmode="numeric" class="form-control cant"></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>

    <div class="row g-3 align-items-end">
        <x-campo name="metodo_pago" label="Método de pago" :opciones="\App\Http\Controllers\VentaController::PAGOS" />
        <div class="col-md-6 text-md-end"><h4>Total: Q <span id="total">0.00</span></h4></div>
    </div>

    <div class="text-end mt-3">
        <a href="{{ route('ventas.index') }}" class="btn btn-light">Cancelar</a>
        <button class="btn btn-primary">Registrar venta</button>
    </div>
</form>
@endsection

@push('scripts')
<script>
var filas = document.querySelectorAll('#tabla tbody tr');
document.addEventListener('input', function (e) {
  if (e.target.classList.contains('cant')) {
    var total = 0;
    filas.forEach(function (f) { total += f.dataset.precio * f.querySelector('.cant').value; });
    document.getElementById('total').textContent = total.toFixed(2);
  } else if (e.target.id === 'buscar') {
    var texto = e.target.value.toLowerCase();
    filas.forEach(function (f) { f.hidden = f.textContent.toLowerCase().indexOf(texto) < 0; });
  }
});
</script>
@endpush