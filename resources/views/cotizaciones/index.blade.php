@extends('layouts.app')

@section('title', 'Cotizaciones')
@section('page-title', 'Cotizaciones')
@section('page-description', 'Cotizaciones provisionales · no descuentan stock ni cuentan en Finanzas')

@section('page-actions')
    <a href="{{ route('cotizaciones.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Nueva cotización
    </a>
@endsection

@section('content')
@php $filtrando = collect(request()->only(['q', 'desde', 'hasta']))->filter()->isNotEmpty(); @endphp
<div class="card-flush">
    <form method="GET" class="toolbar">
        <div class="flex-1">
            <label class="form-label">Buscar</label>
            <div class="input-search">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="q" value="{{ request('q') }}" class="form-input" placeholder="N° de cotización, cliente, DNI, RUC o celular">
            </div>
        </div>
        <div class="lg:w-40">
            <label class="form-label">Desde</label>
            <input type="date" name="desde" value="{{ request('desde') }}" class="form-input">
        </div>
        <div class="lg:w-40">
            <label class="form-label">Hasta</label>
            <input type="date" name="hasta" value="{{ request('hasta') }}" class="form-input">
        </div>
        <div class="flex gap-2">
            <button class="btn-secondary">Filtrar</button>
            @if($filtrando)<a href="{{ route('cotizaciones.index') }}" class="btn-ghost">Limpiar</a>@endif
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="table">
            <thead>
                <tr>
                    <th>Cotización</th>
                    <th>Cliente</th>
                    <th class="hidden md:table-cell">Válida hasta</th>
                    <th class="num">Total</th>
                    <th class="w-px"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($cotizaciones as $cotizacion)
                    <tr>
                        <td class="whitespace-nowrap">
                            <a href="{{ route('cotizaciones.show', $cotizacion) }}" class="font-medium text-gray-900 hover:text-primary-700">{{ $cotizacion->numero_formateado }}</a>
                            <p class="text-xs text-gray-500">{{ $cotizacion->fecha?->format('d/m/Y H:i') }}</p>
                        </td>
                        <td class="max-w-[240px]">
                            <p class="text-gray-900 truncate">{{ $cotizacion->cliente_nombre ?: 'Cliente general' }}</p>
                            @if($cotizacion->cliente_telefono)<p class="text-xs text-gray-500">Cel. {{ $cotizacion->cliente_telefono }}</p>@endif
                        </td>
                        <td class="hidden md:table-cell whitespace-nowrap">
                            @if($cotizacion->validez_dias)
                                {{ $cotizacion->valida_hasta?->format('d/m/Y') }}
                                @if($cotizacion->valida_hasta?->isPast())<span class="badge badge-warning ml-1">Vencida</span>@endif
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="num font-medium text-gray-900">S/ {{ number_format($cotizacion->total, 2) }}</td>
                        <td>
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('cotizaciones.pdf', $cotizacion) }}" target="_blank" class="btn-icon" title="Ver PDF">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </a>
                                <a href="{{ route('cotizaciones.show', $cotizacion) }}" class="btn-icon" title="Ver y enviar por WhatsApp"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                @if($filtrando)
                                    <p class="font-medium text-gray-900">Sin resultados</p>
                                @else
                                    <p class="font-medium text-gray-900">Aún no hay cotizaciones</p>
                                    <p class="mt-1">Arma tu primera cotización y envíala por WhatsApp.</p>
                                    <a href="{{ route('cotizaciones.create') }}" class="btn-primary mt-4">Nueva cotización</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($cotizaciones->hasPages())
        <div class="card-foot">{{ $cotizaciones->links() }}</div>
    @endif
</div>
@endsection
