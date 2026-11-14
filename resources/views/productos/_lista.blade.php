<div class="table-responsive">
<table class="table table-hover align-middle">
    <thead><tr><th>Código</th><th>Nombre</th><th>Categoría</th><th>Precio venta</th><th>Registrado</th><th>Estado</th><th></th></tr></thead>
    <tbody>
    @forelse ($productos as $p)
        <tr>
            <td><span class="codigo">{{ $p->codigo }}</span></td><td>{{ $p->nombre }}</td><td>{{ $p->categoria }}</td>
            <td>Q {{ number_format($p->precio_venta, 2) }}</td><td>{{ $p->fecha_registro }}</td>
            <td><span class="badge text-bg-{{ $p->estado == 'Activo' ? 'success' : 'secondary' }}">{{ $p->estado }}</span></td>
            @include('partials.acciones', ['ruta' => 'productos', 'm' => $p, 'msg' => $p->estado == 'Activo' ? '¿Desactivar este producto?' : '¿Eliminar definitivamente este producto?'])
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Sin resultados</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $productos->links() }}