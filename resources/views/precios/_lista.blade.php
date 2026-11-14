<div class="table-responsive">
<table class="table table-hover align-middle">
    <thead><tr><th>Servicio</th><th>Modelo de equipo</th><th>Precio</th><th>Estado</th><th></th></tr></thead>
    <tbody>
    @forelse ($precios as $p)
        <tr>
            <td>{{ $p->tipo_servicio }}</td><td>{{ $p->modelo_equipo }}</td><td>Q {{ number_format($p->precio, 2) }}</td>
            <td><span class="badge text-bg-{{ $p->estado == 'Activo' ? 'success' : 'secondary' }}">{{ $p->estado }}</span></td>
            <td class="text-nowrap">
                @if (auth()->user()->puede('Tecnico'))
                    <a href="{{ route('precios.edit', $p) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('precios.destroy', $p) }}" data-confirmar="¿Desactivar este precio?" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted">Sin resultados</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $precios->links() }}