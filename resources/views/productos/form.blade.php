@extends('layouts.panel')
@section('titulo', 'Producto')
@section('encabezado', $producto->exists ? 'Editar producto' : 'Crear nuevo producto')
@section('contenido')
<form method="POST" class="row g-3 formulario" action="{{ $producto->exists ? route('productos.update', $producto) : route('productos.store') }}">
    @csrf
    @if ($producto->exists) @method('PUT') @endif

    <x-campo name="categoria" label="Categoría" :opciones="array_keys(\App\Models\Producto::PREFIJOS)" :value="$producto->categoria" />
    <div class="col-md-6">
        <label class="form-label">Código</label>
        <input id="codigo" class="form-control" value="{{ $codigos[old('categoria', $producto->categoria ?? 'Teléfono')] }}" readonly>
    </div>
    <x-campo name="nombre" label="Nombre" ancho="col-12" :value="$producto->nombre" />
    <x-campo name="precio_compra" label="Precio de compra (Q)" type="number" :value="$producto->precio_compra" />
    <x-campo name="precio_venta" label="Precio de venta (Q)" type="number" :value="$producto->precio_venta" />
    <x-campo name="stock" label="Stock" type="number" :value="$producto->stock ?? 0" />
    @if ($producto->exists)
        <x-campo name="estado" label="Estado" :opciones="['Activo', 'Inactivo']" :value="$producto->estado" />
    @endif

    <div class="col-12 text-end">
        <a href="{{ route('productos.index') }}" class="btn btn-light">Cancelar</a>
        <button class="btn btn-primary">Guardar</button>
    </div>
</form>
@endsection

@push('scripts')
<script>
var codigos = @json($codigos), categoria = document.querySelector('[name=categoria]'), codigo = document.getElementById('codigo');
function mostrar() { codigo.value = codigos[categoria.value]; }
categoria.addEventListener('change', mostrar);
mostrar();
</script>
@endpush