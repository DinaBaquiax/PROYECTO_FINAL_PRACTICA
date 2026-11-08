@extends('layouts.panel')
@section('titulo', 'Reportes')
@section('contenido')
<h4>Reportes en PDF</h4>
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card p-3">
            <h6>Reporte específico de producto</h6>
            <p class="text-muted small">Seleccione un producto para generar su PDF</p>
            <form method="GET" action="{{ route('reportes.producto') }}" target="_blank" class="input-group">
                <select name="id_producto" class="form-select">
                    @foreach ($productos as $p)<option value="{{ $p->id_producto }}">{{ $p->codigo }} {{ $p->nombre }}</option>@endforeach
                </select>
                <button class="btn btn-primary">Generar PDF</button>
            </form>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-3">
            <h6>Reporte general de inventario</h6>
            <p class="text-muted small">Exporta los productos registrados en un rango de fechas</p>
            <form method="GET" action="{{ route('reportes.inventario') }}" target="_blank" class="row g-2">
                <div class="col-6"><label class="form-label small">Fecha de inicio</label><input type="date" name="desde" class="form-control" required></div>
                <div class="col-6"><label class="form-label small">Fecha final</label><input type="date" name="hasta" class="form-control" required></div>
                <div class="col-12"><button class="btn btn-primary w-100">Generar PDF</button></div>
            </form>
        </div>
    </div>
</div>
@endsection