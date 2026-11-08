<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px }
        table { width: 100%; border-collapse: collapse }
        th, td { border: 1px solid #999; padding: 4px; text-align: left }
        th { background: #0f3a40; color: #fff }
    </style>
</head>
<body>
    <h3>BETHEL TOTO — {{ $titulo }}</h3>
    <table>
        <tr><th>Código</th><th>Nombre</th><th>Categoría</th><th>Compra</th><th>Venta</th><th>Stock</th><th>Registro</th></tr>
        @foreach ($productos as $p)
            <tr>
                <td>{{ $p->codigo }}</td><td>{{ $p->nombre }}</td><td>{{ $p->categoria }}</td>
                <td>Q {{ number_format($p->precio_compra, 2) }}</td><td>Q {{ number_format($p->precio_venta, 2) }}</td>
                <td>{{ $p->stock }}</td><td>{{ $p->fecha_registro }}</td>
            </tr>
        @endforeach
    </table>
    <p>Generado: {{ now()->format('d/m/Y H:i') }}</p>
</body>
</html>