<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Inicio') · {{ config('app.name', 'MultiSoft') }}</title>
    <meta name="description" content="@yield('description', 'Sistema de gestión de inventario y ventas para negocios')">

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                    colors: {
                        // Paleta corregida (antes 50/100 eran tonos oscuros y el texto no se leía)
                        primary: {
                            50: '#f0fdfa', 100: '#ccfbf1', 200: '#99f6e4', 300: '#5eead4', 400: '#2dd4bf',
                            500: '#218786', 600: '#1d7874', 700: '#196663', 800: '#165b5c', 900: '#134e4a',
                        },
                    },
                    boxShadow: {
                        soft: '0 1px 2px rgba(16,24,40,.04), 0 1px 3px rgba(16,24,40,.06)',
                    },
                },
            },
        };
    </script>

    {{-- Componentes reutilizables del sistema de diseño --}}
    <style type="text/tailwindcss">
        @layer components {
            /* ---------- Tarjetas ---------- */
            .card { @apply bg-white rounded-xl border border-gray-200 shadow-soft p-6; }
            .card-flush { @apply bg-white rounded-xl border border-gray-200 shadow-soft overflow-hidden; }
            .card-header { @apply mb-5; }
            .card-title { @apply text-[15px] font-semibold text-gray-900; }
            .card-subtitle { @apply text-sm text-gray-500 mt-0.5; }
            .card-head { @apply flex flex-wrap items-center justify-between gap-3 px-5 py-4 border-b border-gray-100; }
            .card-foot { @apply px-5 py-3 border-t border-gray-100 bg-gray-50/60; }

            /* ---------- Botones ---------- */
            .btn { @apply inline-flex items-center justify-center gap-2 rounded-lg px-3.5 py-2 text-sm font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 focus-visible:ring-offset-1 disabled:opacity-50 disabled:cursor-not-allowed whitespace-nowrap; }
            .btn-primary { @apply btn text-white bg-primary-600 hover:bg-primary-700 shadow-sm; }
            .btn-secondary { @apply btn text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 shadow-sm; }
            .btn-ghost { @apply btn text-gray-600 hover:bg-gray-100 hover:text-gray-900; }
            .btn-danger { @apply btn text-white bg-red-600 hover:bg-red-700 shadow-sm; }
            .btn-danger-soft { @apply btn text-red-700 bg-red-50 hover:bg-red-100; }
            .btn-sm { @apply px-2.5 py-1.5 text-xs; }
            .btn-lg { @apply px-5 py-2.5 text-[15px]; }
            .btn-icon { @apply inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:text-gray-900 hover:bg-gray-100 transition; }
            .btn-icon-danger { @apply btn-icon hover:text-red-600 hover:bg-red-50; }
            .link { @apply text-sm font-medium text-primary-700 hover:text-primary-800 hover:underline; }

            /* ---------- Formularios ---------- */
            .form-label { @apply block text-sm font-medium text-gray-700 mb-1.5; }
            .form-input { @apply block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20 disabled:bg-gray-50 disabled:text-gray-500; }
            .form-input-error { @apply border-red-400 focus:border-red-500 focus:ring-red-500/20; }
            .form-error { @apply mt-1 text-xs text-red-600; }
            .form-file { @apply block w-full text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-gray-100 file:px-3 file:py-2 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-200; }
            .form-help { @apply mt-1 text-xs text-gray-500; }
            .form-section { @apply grid grid-cols-1 lg:grid-cols-3 gap-x-8 gap-y-4 py-6 border-b border-gray-100; }
            .form-section:first-child { @apply pt-0; }
            .form-section:last-child { @apply border-b-0 pb-0; }
            .form-section-title { @apply text-sm font-semibold text-gray-900; }
            .form-section-text { @apply mt-1 text-sm text-gray-500; }
            .input-addon { @apply relative; }
            .input-addon > span { @apply absolute inset-y-0 left-0 flex items-center pl-3 text-sm text-gray-500 pointer-events-none; }
            .input-addon > .form-input { @apply pl-9; }
            .input-search { @apply relative; }
            .input-search > svg { @apply absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none; }
            .input-search > .form-input { @apply pl-9; }

            .choice { @apply flex flex-col gap-1 rounded-lg border border-gray-300 p-3.5 cursor-pointer transition hover:border-gray-400; }
            .choice-active { @apply border-primary-500 ring-1 ring-primary-500 bg-primary-50/40; }

            /* ---------- Insignias y alertas ---------- */
            .badge { @apply inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset whitespace-nowrap; }
            .badge-primary { @apply bg-primary-50 text-primary-700 ring-primary-600/20; }
            .badge-success { @apply bg-emerald-50 text-emerald-700 ring-emerald-600/20; }
            .badge-warning { @apply bg-amber-50 text-amber-800 ring-amber-600/20; }
            .badge-danger { @apply bg-red-50 text-red-700 ring-red-600/20; }
            .badge-info { @apply bg-sky-50 text-sky-700 ring-sky-600/20; }
            .badge-gray { @apply bg-gray-50 text-gray-600 ring-gray-500/20; }
            .dot { @apply inline-block w-1.5 h-1.5 rounded-full; }

            .alert { @apply flex items-start gap-3 rounded-lg border p-4 text-sm; }
            .alert-success { @apply bg-emerald-50 border-emerald-200 text-emerald-800; }
            .alert-warning { @apply bg-amber-50 border-amber-200 text-amber-800; }
            .alert-danger { @apply bg-red-50 border-red-200 text-red-800; }
            .alert-info { @apply bg-sky-50 border-sky-200 text-sky-800; }

            /* ---------- Tablas ---------- */
            .table { @apply min-w-full text-sm; }
            .table thead th { @apply bg-gray-50 px-5 py-2.5 text-left text-xs font-medium uppercase tracking-wide text-gray-500 border-b border-gray-200 whitespace-nowrap; }
            .table tbody td { @apply px-5 py-3 text-gray-700 border-b border-gray-100 align-middle; }
            .table tbody tr:last-child td { @apply border-b-0; }
            .table tbody tr { @apply transition-colors hover:bg-gray-50/80; }
            .table tfoot td { @apply px-5 py-3 border-t border-gray-200 bg-gray-50/60; }
            .num { @apply text-right tabular-nums whitespace-nowrap; }
            .table thead th.num { @apply text-right; }
            .table thead th.center, .table tbody td.center { @apply text-center; }

            /* ---------- Indicadores ---------- */
            .stat-card { @apply bg-white rounded-xl border border-gray-200 shadow-soft p-5; }
            .stat-icon { @apply w-9 h-9 rounded-lg flex items-center justify-center mb-3; }
            .stat-label { @apply text-sm text-gray-500; }
            .stat-value { @apply mt-1 text-lg sm:text-2xl font-semibold text-gray-900 tracking-tight tabular-nums whitespace-nowrap; }
            .stat-foot { @apply mt-1 text-xs text-gray-500; }

            /* ---------- Varios ---------- */
            .toolbar { @apply flex flex-col lg:flex-row lg:items-end gap-3 p-4 border-b border-gray-100; }
            .avatar { @apply inline-flex items-center justify-center shrink-0 rounded-full bg-primary-50 text-primary-700 font-semibold ring-1 ring-primary-600/10; }
            .thumb { @apply shrink-0 rounded-lg border border-gray-200 bg-gray-50 object-cover; }
            .tabs { @apply flex flex-wrap sm:flex-nowrap gap-1 rounded-lg bg-gray-100 p-1; }
            .tab { @apply flex-1 rounded-md px-3 py-1.5 text-sm font-medium text-gray-600 text-center whitespace-nowrap transition hover:text-gray-900; }
            .tab-active { @apply bg-white text-gray-900 shadow-sm; }
            .empty-state { @apply px-6 py-12 text-center text-sm text-gray-500; }
            .empty-icon { @apply mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400; }
            .desc-list { @apply divide-y divide-gray-100 text-sm; }
            .desc-list > div { @apply flex justify-between gap-4 py-2.5; }
            .desc-list dt { @apply text-gray-500; }
            .desc-list dd { @apply font-medium text-gray-900 text-right; }

            .nav-link { @apply flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-300 transition hover:bg-white/5 hover:text-white; }
            .nav-link-active { @apply bg-primary-500/15 text-white ring-1 ring-inset ring-primary-400/30; }
            .nav-section { @apply px-3 pt-5 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500; }
        }
    </style>

    <style>
        [x-cloak] { display: none !important; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(148,163,184,.4); border-radius: 3px; }
        .bg-gradient-teal { background: linear-gradient(135deg, #218786 0%, #1d7874 100%); }

        /* Celular: las tablas se muestran como tarjetas (una fila = una tarjeta).
           Cada celda toma su etiqueta del encabezado (data-label, lo pone el JS del layout).
           Para mantener una tabla normal: class="table table-plain". */
        .celda-valor { display: contents; }

        @media (max-width: 1023px) {
            /* Filtros: listas y fechas en dos columnas; buscador y botones a lo ancho */
            .toolbar.toolbar { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .toolbar.toolbar > * { grid-column: span 2 / span 2; width: auto; }
            .toolbar.toolbar > :has(> select), .toolbar.toolbar > :has(> input[type="date"]) { grid-column: span 1 / span 1; }
        }

        @media (max-width: 639px) {
            table.table:not(.hidden):not(.table-plain) { display: block; min-width: 0; }
            table.table:not(.hidden):not(.table-plain) thead { display: none; }
            table.table:not(.hidden):not(.table-plain) :is(tbody, tfoot) { display: block; }
            table.table:not(.hidden):not(.table-plain) tbody tr {
                display: block; padding: .75rem 1.25rem; border-bottom: 1px solid #f3f4f6;
            }
            table.table:not(.hidden):not(.table-plain) tbody tr:last-child { border-bottom: 0; }
            table.table:not(.hidden):not(.table-plain) tbody td:not(.hidden) {
                display: flex; align-items: center; justify-content: space-between; gap: .75rem;
                padding: .25rem 0; border: 0; text-align: right; min-width: 0;
            }
            table.table:not(.hidden):not(.table-plain) tbody td:not(.hidden)::before {
                content: attr(data-label); flex-shrink: 0; text-align: left;
                font-size: .75rem; font-weight: 400; color: #6b7280;
            }
            table.table:not(.hidden):not(.table-plain) tbody td .celda-valor { display: block; min-width: 0; text-align: right; }
            table.table:not(.hidden):not(.table-plain) tbody td .celda-valor * { text-align: right; }
            table.table:not(.hidden):not(.table-plain) tbody td .celda-valor > * { margin-left: auto; }
            /* En tarjeta hay espacio: los textos recortados con "…" se muestran completos */
            table.table:not(.hidden):not(.table-plain) tbody td .truncate { white-space: normal; overflow: visible; text-overflow: clip; }
            table.table:not(.hidden):not(.table-plain) tbody td [class*="max-w-"] { max-width: none; }
            table.table:not(.hidden):not(.table-plain) tbody td[data-label=""] .celda-valor { display: flex; justify-content: flex-end; gap: .25rem; }
            /* Primera celda = título de la tarjeta */
            table.table:not(.hidden):not(.table-plain) tbody td:first-child:not(.hidden) {
                display: block; text-align: left; padding: 0 0 .375rem;
            }
            table.table:not(.hidden):not(.table-plain) tbody td:first-child::before,
            table.table:not(.hidden):not(.table-plain) tbody td[data-label=""]::before,
            table.table:not(.hidden):not(.table-plain) tbody td[colspan]::before { content: none; }
            /* Celda de acciones (sin encabezado) y filas vacías */
            table.table:not(.hidden):not(.table-plain) tbody td[data-label=""]:not(:first-child) { justify-content: flex-end; padding-top: .5rem; }
            table.table:not(.hidden):not(.table-plain) tbody td[colspan] { display: block; text-align: center; }
            table.table:not(.hidden):not(.table-plain) tfoot tr {
                display: flex; justify-content: space-between; align-items: center; gap: .75rem;
                padding: .75rem 1.25rem; background: #f9fafb; border-top: 1px solid #e5e7eb;
            }
            table.table:not(.hidden):not(.table-plain) tfoot td { display: block; padding: 0; border: 0; background: none; }
            table.table:not(.hidden):not(.table-plain) tfoot td:empty { display: none; }
        }
    </style>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.4/dist/sweetalert2.all.min.js"></script>

    @stack('styles')
</head>
@php
    $usuarioActual = auth()->user();
    $empresaActual = $usuarioActual?->empresa;
    $esAdmin = $usuarioActual?->esAdmin();
    $rolNombre = ['admin' => 'Administrador', 'encargado' => 'Encargado', 'usuario' => 'Vendedor'][$usuarioActual->rol ?? ''] ?? ucfirst($usuarioActual->rol ?? '');

    $iconos = [
        'home' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
        'pos' => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z',
        'box' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
        'tag' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
        'truck' => 'M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0',
        'receipt' => 'M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z',
        'ticket' => 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z',
        'cotizacion' => 'M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z',
        'doc' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        'users' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
        'cash' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z',
        'chart' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
        'user-cog' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197',
        'compras' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9zm7 3v5m-2.5-2.5h5',
        'kardex' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
        'cog' =>'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z',
    ];

    $menu = [
        null => [
            ['Inicio', 'dashboard', 'dashboard', 'home'],
            ['Punto de venta', 'ventas.create', 'ventas.create', 'pos'],
            ['Ticket', 'tickets.create', 'tickets.*', 'ticket'],
            ['Cotización', 'cotizaciones.create', 'cotizaciones.*', 'cotizacion'],
        ],
        'Inventario' => [
            ['Productos', 'repuestos.index', 'repuestos.*', 'box'],
            ['Categorías', 'categorias.index', 'categorias.*', 'tag'],
            ['Proveedores', 'proveedores.index', 'proveedores.*', 'truck'],
            ['Kardex', 'kardex.index', 'kardex.*', 'kardex'],
        ],
        'Ventas' => [
            ['Historial de ventas', 'ventas.index', ['ventas.index', 'ventas.show', 'ventas.historial'], 'receipt'],
            ['Comprobantes SUNAT', 'comprobantes.index', 'comprobantes.*', 'doc'],
            ['Clientes', 'clientes.index', 'clientes.*', 'users'],
        ],
        'Gestión' => [
            ['Finanzas', 'finanzas.index', 'finanzas.*', 'cash'],
            ['Reportes', 'reportes.index', 'reportes.*', 'chart'],
        ],
    ];

    // Compras: administradores y encargados
    if (in_array($usuarioActual->rol ?? '', ['admin', 'encargado'])) {
        array_splice($menu['Inventario'], 1, 0, [['Compras', 'compras.index', 'compras.*', 'compras']]);
    }

    if ($esAdmin) {
        $menu['Administración'] = [
            ['Usuarios', 'usuarios.index', 'usuarios.*', 'user-cog'],
            ['Empresa y SUNAT', 'empresa.index', 'empresa.*', 'cog'],
        ];
    }
@endphp
<body class="bg-gray-50 font-sans antialiased text-gray-800">
<div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden">

    {{-- Fondo móvil --}}
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
         x-transition.opacity class="fixed inset-0 z-30 bg-gray-900/50 backdrop-blur-sm lg:hidden"></div>

    {{-- ===================== SIDEBAR ===================== --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-40 w-64 flex flex-col bg-slate-900 transition-transform duration-300 ease-in-out lg:static lg:translate-x-0">

        {{-- Marca --}}
        <div class="flex items-center gap-3 px-5 h-16 shrink-0 border-b border-white/5">
            @if($empresaActual?->logo_url)
                <img src="{{ $empresaActual->logo_url }}" alt="" class="w-9 h-9 rounded-xl object-contain bg-white p-1">
            @else
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center shadow-lg shadow-primary-900/40">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $iconos['box'] }}"/></svg>
                </div>
            @endif
            <div class="min-w-0">
                <p class="text-sm font-bold text-white truncate">{{ $empresaActual->nombre_comercial ?? $empresaActual->nombre ?? 'MultiSoft' }}</p>
                <p class="text-[11px] text-slate-400">Inventario y ventas</p>
            </div>
            <button @click="sidebarOpen = false" class="ml-auto p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 lg:hidden" aria-label="Cerrar menú">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Navegación --}}
        <nav class="flex-1 overflow-y-auto custom-scrollbar px-3 pb-6">
            @foreach($menu as $seccion => $items)
                @if($seccion)
                    <p class="nav-section">{{ $seccion }}</p>
                @else
                    <div class="pt-4"></div>
                @endif
                <div class="space-y-0.5">
                    @foreach($items as [$label, $ruta, $patron, $icono])
                        @php $activo = request()->routeIs(...(array) $patron); @endphp
                        <a href="{{ route($ruta) }}" class="nav-link {{ $activo ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5 shrink-0 {{ $activo ? 'text-primary-300' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $iconos[$icono] }}"/>
                            </svg>
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>

        {{-- Ambiente SUNAT --}}
        @if($empresaActual?->facturacion_activa)
            <div class="mx-3 mb-3 rounded-xl px-3 py-2 text-xs {{ $empresaActual->esBeta() ? 'bg-amber-500/10 text-amber-300' : 'bg-emerald-500/10 text-emerald-300' }}">
                <span class="inline-block w-1.5 h-1.5 rounded-full mr-1.5 align-middle {{ $empresaActual->esBeta() ? 'bg-amber-400' : 'bg-emerald-400' }}"></span>
                SUNAT: {{ $empresaActual->esBeta() ? 'modo pruebas' : 'producción' }}
            </div>
        @endif
    </aside>

    {{-- ===================== CONTENIDO ===================== --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 shrink-0 bg-white/80 backdrop-blur border-b border-gray-200/70 sticky top-0 z-20">
            <div class="h-full flex items-center gap-3 px-4 lg:px-8">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 -ml-2 rounded-lg text-gray-500 hover:bg-gray-100" aria-label="Abrir menú">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                <p class="text-sm font-semibold text-gray-900 truncate lg:hidden">{{ $empresaActual->nombre_comercial ?? $empresaActual->nombre ?? 'MultiSoft' }}</p>

                <div class="ml-auto flex items-center gap-2">
                    <a href="{{ route('ventas.create') }}" class="hidden sm:inline-flex btn-primary !py-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Nueva venta
                    </a>

                    {{-- Menú de usuario --}}
                    <div x-data="{ open: false }" class="relative" @keydown.escape.window="open = false">
                        <button @click="open = !open" class="flex items-center gap-2.5 rounded-xl p-1.5 pr-2 hover:bg-gray-100 transition">
                            <span class="w-8 h-8 rounded-full bg-primary-100 text-primary-700 flex items-center justify-center text-sm font-bold">
                                {{ mb_strtoupper(mb_substr($usuarioActual->nombre ?? 'U', 0, 1)) }}
                            </span>
                            <span class="hidden md:block text-left leading-tight">
                                <span class="block text-sm font-semibold text-gray-900 max-w-[140px] truncate">{{ $usuarioActual->nombre ?? '' }}</span>
                                <span class="block text-xs text-gray-500">{{ $rolNombre }}</span>
                            </span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div x-show="open" x-cloak @click.outside="open = false" x-transition.origin.top.right
                             class="absolute right-0 mt-2 w-56 rounded-2xl bg-white border border-gray-200 shadow-xl p-1.5">
                            <div class="px-3 py-2 border-b border-gray-100 mb-1">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ $usuarioActual->nombre ?? '' }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ $usuarioActual->correo ?? '' }}</p>
                            </div>
                            @if($esAdmin)
                                <a href="{{ route('empresa.index') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Configuración de empresa</a>
                                <a href="{{ route('usuarios.index') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Usuarios</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-red-600 hover:bg-red-50">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    Cerrar sesión
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto custom-scrollbar">
            <div class="max-w-7xl mx-auto px-4 py-6 lg:px-8 lg:py-8">
                @hasSection('page-title')
                    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                        <div class="min-w-0">
                            @hasSection('breadcrumb')
                                <nav class="mb-1.5 flex items-center gap-1.5 text-sm text-gray-500">@yield('breadcrumb')</nav>
                            @endif
                            <h1 class="text-xl sm:text-2xl font-semibold text-gray-900 tracking-tight truncate">@yield('page-title')</h1>
                            @hasSection('page-description')
                                <p class="mt-1 text-sm text-gray-500">@yield('page-description')</p>
                            @endif
                        </div>
                        @hasSection('page-actions')
                            <div class="flex flex-wrap items-center gap-2 shrink-0">@yield('page-actions')</div>
                        @endif
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</div>

<script>
    // Etiquetas para las tablas en modo tarjeta (celular): copia el texto
    // del encabezado a cada celda. También cubre filas que Alpine agrega después.
    (() => {
        const etiquetar = () => document.querySelectorAll('table.table').forEach((tabla) => {
            const titulos = [...tabla.querySelectorAll('thead th')].map((th) => th.textContent.trim());
            tabla.querySelectorAll('tbody tr').forEach((tr) => {
                let i = 0;
                [...tr.children].forEach((td, n) => {
                    if (!td.hasAttribute('data-label')) td.setAttribute('data-label', titulos[i] ?? '');
                    i += td.colSpan || 1;
                    // Agrupa el contenido en un solo bloque (en escritorio es "display: contents", no cambia nada)
                    const envuelto = td.childNodes.length === 1 && td.firstElementChild?.classList.contains('celda-valor');
                    if (n > 0 && td.colSpan === 1 && td.childNodes.length && !envuelto) {
                        const caja = document.createElement('div');
                        caja.className = 'celda-valor';
                        caja.append(...td.childNodes);
                        td.append(caja);
                    }
                });
            });
        });
        document.addEventListener('DOMContentLoaded', () => {
            etiquetar();
            // Solo observa nodos agregados; poner data-label no vuelve a disparar el observador.
            new MutationObserver(etiquetar).observe(document.body, { childList: true, subtree: true });
        });
    })();

    document.addEventListener('DOMContentLoaded', () => {
        // Tema común para los diálogos
        window.Dialogo = Swal.mixin({
            buttonsStyling: false,
            customClass: {
                popup: 'rounded-xl',
                title: 'text-lg font-semibold text-gray-900',
                htmlContainer: 'text-sm text-gray-600',
                confirmButton: 'btn-primary mx-1',
                cancelButton: 'btn-secondary mx-1',
                denyButton: 'btn-danger mx-1',
                input: 'form-input',
            },
            reverseButtons: true,
        });

        // Avisos breves (los textos llegan como JSON para no romper el JS)
        window.aviso = (text, icon = 'success', timer = 3500) => Swal.fire({
            toast: true, position: 'top-end', showConfirmButton: false, timerProgressBar: true,
            showCloseButton: true, icon, text, timer,
        });

        [
            ['success', @json(session('success')), 4000],
            ['error', @json(session('error')), 6000],
            ['warning', @json(session('warning')), 5000],
        ].forEach(([icon, text, timer]) => { if (text) aviso(text, icon, timer); });

        // Confirmación: <form data-confirm="¿Eliminar?" data-confirm-text="Eliminar" data-confirm-danger>
        document.addEventListener('submit', async (e) => {
            const form = e.target;
            if (!form.dataset.confirm || form.dataset.confirmado) return;
            e.preventDefault();
            const peligro = form.hasAttribute('data-confirm-danger');
            const r = await Dialogo.fire({
                title: form.dataset.confirm,
                text: form.dataset.confirmDetalle || '',
                icon: peligro ? 'warning' : 'question',
                showCancelButton: true,
                confirmButtonText: form.dataset.confirmText || 'Confirmar',
                cancelButtonText: 'Cancelar',
                customClass: { confirmButton: (peligro ? 'btn-danger' : 'btn-primary') + ' mx-1', cancelButton: 'btn-secondary mx-1', popup: 'rounded-xl', title: 'text-lg font-semibold text-gray-900', htmlContainer: 'text-sm text-gray-600' },
            });
            if (r.isConfirmed) {
                form.dataset.confirmado = '1';
                form.requestSubmit ? form.requestSubmit() : form.submit();
            }
        }, true);
    });
</script>

@stack('scripts')
</body>
</html>
