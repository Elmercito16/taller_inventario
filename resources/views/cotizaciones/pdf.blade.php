<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cotización {{ $cotizacion->numero_formateado }}</title>
    <style>
        @page { margin: 16mm 14mm; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1f2937; line-height: 1.4; }
        table { width: 100%; border-collapse: collapse; }
        .muted { color: #6b7280; }
        .right { text-align: right; }
        .center { text-align: center; }
        .nombre { font-size: 15px; font-weight: bold; color: #111827; }
        .caja { border: 1.5px solid #218786; border-radius: 6px; padding: 8px 10px; text-align: center; }
        .caja .titulo { font-size: 13px; font-weight: bold; color: #218786; letter-spacing: 1px; }
        .caja .numero { font-size: 12px; font-weight: bold; margin-top: 2px; }
        .seccion { margin-top: 14px; }
        .etiqueta { font-size: 8px; font-weight: bold; text-transform: uppercase; letter-spacing: .5px; color: #6b7280; }
        .items th { background: #218786; color: #fff; font-size: 9px; text-transform: uppercase; padding: 6px 8px; text-align: left; }
        .items th.right { text-align: right; }
        .items th.center { text-align: center; }
        .items td { padding: 6px 8px; border-bottom: 1px solid #e5e7eb; vertical-align: top; }
        .items tr:nth-child(even) td { background: #f9fafb; }
        .total td { padding: 8px; font-size: 13px; font-weight: bold; }
        .total .monto { background: #e8f4f4; color: #176a69; }
        .nota { margin-top: 14px; padding: 8px 10px; background: #f9fafb; border-left: 3px solid #218786; }
        .pie { position: fixed; bottom: -6mm; left: 0; right: 0; text-align: center; font-size: 8px; color: #9ca3af; }
    </style>
</head>
<body>
    @php
        $logo = $empresa?->logoDataUri();
        $direccion = $empresa?->direccion_fiscal ?: $empresa?->direccion;
    @endphp

    {{-- Cabecera: logo + empresa a la izquierda, número a la derecha --}}
    <table>
        <tr>
            @if($logo)
                <td style="width: 26mm; vertical-align: top;">
                    <img src="{{ $logo }}" alt="Logo" style="max-width: 24mm; max-height: 24mm;">
                </td>
            @endif
            <td style="vertical-align: top;">
                <div class="nombre">{{ $empresa?->nombre_comercial ?: ($empresa?->nombre ?? 'MI NEGOCIO') }}</div>
                <div class="muted">
                    @if($empresa?->razon_social && $empresa->razon_social !== $empresa->nombre_comercial){{ $empresa->razon_social }}<br>@endif
                    @if($empresa?->ruc)RUC: {{ $empresa->ruc }}<br>@endif
                    @if($direccion){{ $direccion }}<br>@endif
                    @if($empresa?->telefono)Telf: {{ $empresa->telefono }}@endif
                    @if($empresa?->telefono && $empresa?->email) · @endif
                    @if($empresa?->email){{ $empresa->email }}@endif
                </div>
            </td>
            <td style="width: 52mm; vertical-align: top;">
                <div class="caja">
                    <div class="titulo">COTIZACIÓN</div>
                    <div class="numero">N° {{ $cotizacion->numero_formateado }}</div>
                </div>
            </td>
        </tr>
    </table>

    {{-- Cliente y fechas --}}
    <table class="seccion">
        <tr>
            <td style="vertical-align: top;">
                <div class="etiqueta">Cliente</div>
                <div style="font-weight: bold; font-size: 11px;">{{ $cotizacion->cliente_nombre ?: 'Cliente general' }}</div>
                @if($cotizacion->cliente_documento)<div>{{ $cotizacion->tipo_documento }}: {{ $cotizacion->cliente_documento }}</div>@endif
                @if($cotizacion->cliente_telefono)<div>Celular: {{ $cotizacion->cliente_telefono }}</div>@endif
            </td>
            <td style="width: 52mm; vertical-align: top;" class="right">
                <div class="etiqueta">Fecha</div>
                <div>{{ $cotizacion->fecha?->format('d/m/Y') }}</div>
                @if($cotizacion->validez_dias)
                    <div class="etiqueta" style="margin-top: 4px;">Válida hasta</div>
                    <div>{{ $cotizacion->valida_hasta?->format('d/m/Y') }}</div>
                @endif
            </td>
        </tr>
    </table>

    {{-- Productos --}}
    <table class="items seccion">
        <thead>
            <tr>
                <th style="width: 6%;" class="center">#</th>
                <th>Producto</th>
                <th style="width: 12%;" class="right">Cant.</th>
                <th style="width: 16%;" class="right">P. unit.</th>
                <th style="width: 17%;" class="right">Importe</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cotizacion->items as $i => $item)
                <tr>
                    <td class="center muted">{{ $i + 1 }}</td>
                    <td>{{ $item['descripcion'] }}</td>
                    <td class="right">{{ $cotizacion->cantidadTexto($item['cantidad']) }}</td>
                    <td class="right">S/ {{ number_format($item['precio'], 2) }}</td>
                    <td class="right">S/ {{ number_format($item['importe'], 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="total">
        <tr>
            <td class="right" style="width: 70%;">TOTAL</td>
            <td class="right monto">S/ {{ number_format($cotizacion->total, 2) }}</td>
        </tr>
    </table>
    <div class="muted" style="margin-top: 4px;">SON: {{ $cotizacion->total_letras }}</div>

    @if($cotizacion->observaciones)
        <div class="nota">
            <div class="etiqueta">Observaciones</div>
            {!! nl2br(e($cotizacion->observaciones)) !!}
        </div>
    @endif

    <div class="pie">Cotización referencial · no es un comprobante de pago</div>
</body>
</html>
