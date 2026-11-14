<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Bethel Toto · @yield('titulo')</title>
    <script>try { if (localStorage.getItem('menuOculto') === '1') document.documentElement.classList.add('menu-oculto'); } catch (e) {}</script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/panel.css') }}" rel="stylesheet">
</head>
<body>
<header class="barra">
    <div class="marca">
        <button id="alternar" type="button" class="btn" aria-label="Mostrar u ocultar menú"><i class="bi bi-list fs-5"></i></button>
        <strong>BETHEL TOTO</strong>
    </div>
    <span class="encabezado">@yield('encabezado')</span>
</header>

<div class="cuerpo">
    <aside class="sidebar" id="menu">
        @php
            $menu = [
                'GENERAL'        => [['inicio', 'house', 'Inicio', ['Atencion', 'Tecnico']]],
                'INVENTARIO'     => [['productos.index', 'briefcase', 'Productos y Accesorios', ['Atencion']]],
                'VENTAS'         => [['ventas.index', 'cart', 'Ventas', ['Atencion']]],
                'TALLER TÉCNICO' => [['reparaciones.index', 'wrench', 'Reparaciones', ['Atencion', 'Tecnico']],
                                     ['precios.index', 'currency-dollar', 'Precios de servicio', ['Atencion', 'Tecnico']]],
                'REPORTES'       => [['reportes', 'file-earmark-pdf', 'Reportes en PDF', ['Atencion']]],
            ];
        @endphp
        @foreach ($menu as $seccion => $enlaces)
            @php $visibles = array_filter($enlaces, fn ($e) => auth()->user()->puede(...$e[3])); @endphp
            @if ($visibles)
                <small class="px-3 mt-3 d-block fw-bold">{{ $seccion }}</small>
                @foreach ($visibles as [$ruta, $icono, $texto])
                    <a href="{{ route($ruta) }}" @class(['active' => request()->routeIs(Str::before($ruta, '.') . '*')])>
                        <i class="bi bi-{{ $icono }}"></i> {{ $texto }}
                    </a>
                @endforeach
            @endif
        @endforeach
        <form method="POST" action="{{ route('logout') }}" class="mt-auto p-3">
            @csrf <button class="btn btn-outline-light btn-sm w-100">Cerrar sesión</button>
        </form>
    </aside>

    <main class="p-3 p-lg-4">@yield('contenido')</main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/panel.js') }}"></script>
@if (session('ok'))
    <script>Swal.fire({icon: 'success', title: @json(session('ok')), timer: 1800, showConfirmButton: false})</script>
@endif
@if ($errors->any())
    <script>Swal.fire({icon: 'error', title: 'Revisa los datos', html: @json(implode('<br>', array_map('e', $errors->all())))})</script>
@endif
@stack('scripts')
</body>
</html>