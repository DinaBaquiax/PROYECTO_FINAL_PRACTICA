<div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>N.º</th><th>Cliente</th><th>Equipo</th><th>Falla</th><th>Costo final</th><th>Registro</th><th>Estado</th><th></th></tr></thead>
    <tbody>
    @php $estados = array_keys(\App\Models\Reparacion::ESTADOS); @endphp
    @forelse ($items as $r)
        @php $actual = array_search($r->estado, $estados); @endphp
        <tr>
            <td><span class="codigo">{{ $r->id_orden }}</span></td>
            <td>{{ $r->nombre_cliente }}</td><td>{{ $r->modelo_equipo }}</td><td>{{ $r->falla_reportada }}</td>
            <td class="text-nowrap">{{ $r->costo_final !== null ? 'Q ' . number_format($r->costo_final, 2) : '—' }}</td>
            <td class="text-nowrap">
                {{ $r->fecha_ingreso->format('d-m-Y H:i') }}
                @if ($r->fecha_entrega)<small class="d-block text-muted">Entregado: {{ $r->fecha_entrega->format('d-m-Y H:i') }}</small>@endif
            </td>
            <td>
                <div class="estados">
                    @foreach ($estados as $i => $e)
                        <label class="form-check">
                            <input type="checkbox" class="form-check-input check-estado" @checked($i <= $actual) @disabled($i == 0)
                                   data-url="{{ route('reparaciones.estado', $r) }}"
                                   data-marcar="{{ $e }}" data-desmarcar="{{ $estados[$i - 1] ?? $e }}">
                            {{ $e }}
                        </label>
                    @endforeach
                </div>
            </td>
            @include('partials.acciones', ['ruta' => 'reparaciones', 'm' => $r, 'msg' => '¿Está seguro de eliminar esta orden de reparación?'])
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted">Sin resultados</td></tr>
    @endforelse
    </tbody>
</table>
</div>