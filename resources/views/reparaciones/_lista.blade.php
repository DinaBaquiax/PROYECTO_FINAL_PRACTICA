@include('reparaciones._tabla', ['items' => $reparaciones])
{{ $reparaciones->links() }}

<div class="card mt-4">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <strong class="fs-5 text-black">Equipos reparados y entregados</strong>
        <small class="text-muted">
            Reparados: {{ $terminadas->where('estado', 'Reparado')->count() }} ·
            Entregados esta semana: {{ $terminadas->where('estado', 'Entregado')->count() }} ·
            Los entregados se retiran cada lunes
        </small>
    </div>
    @include('reparaciones._tabla', ['items' => $terminadas])
</div>