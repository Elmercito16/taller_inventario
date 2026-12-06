@extends('layouts.app')

@section('title', 'Cotización ' . $cotizacion->numero_formateado)
@section('breadcrumb')
    <a href="{{ route('cotizaciones.index') }}" class="hover:text-gray-900">Cotizaciones</a>
    <span class="text-gray-300">/</span>
    <span class="text-gray-900">{{ $cotizacion->numero_formateado }}</span>
@endsection
@section('page-title', 'Cotización ' . $cotizacion->numero_formateado)
@section('page-description', $cotizacion->fecha?->format('d/m/Y H:i') . ' · ' . ($cotizacion->usuario->nombre ?? ''))

@section('content')
<div class="max-w-2xl mx-auto space-y-4">

    {{-- Acciones principales --}}
    <div class="space-y-3" x-data="compartirPdf(@js(route('cotizaciones.pdf', $cotizacion)), @js('Cotizacion_' . $cotizacion->numero_formateado . '.pdf'))">
        {{-- Celular: comparte el archivo PDF (menú Compartir → WhatsApp) --}}
        <button type="button" x-show="soportado" x-cloak @click="compartir()" :disabled="cargando"
                class="btn btn-lg w-full !py-3.5 bg-[#25D366] hover:bg-[#1ebe5a] text-white font-semibold shadow-sm">
            <svg x-show="!cargando" class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            <svg x-show="cargando" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"/><path fill="currentColor" class="opacity-75" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/></svg>
            <span x-text="cargando ? 'Preparando PDF…' : 'Enviar PDF por WhatsApp'"></span>
        </button>
        <p x-show="soportado" x-cloak class="text-center text-xs text-gray-500">Se abre el menú Compartir: elige WhatsApp y el contacto.</p>

        {{-- Computadora (o navegador sin "Compartir archivos"): mensaje con enlace al PDF --}}
        <a href="{{ $whatsapp }}" target="_blank" rel="noopener"
           :class="soportado ? 'btn-secondary !py-2.5' : 'btn-lg !py-3 bg-[#25D366] hover:bg-[#1ebe5a] text-white font-semibold shadow-sm'"
           class="btn w-full">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            <span x-text="soportado ? 'Enviar como mensaje (con enlace)' : 'Enviar por WhatsApp'">Enviar por WhatsApp</span>
        </a>
        @unless($cotizacion->whatsapp_numero)
            <p x-show="!soportado" class="text-center text-xs text-gray-500">
                @if($cotizacion->cliente_telefono)
                    El número «{{ $cotizacion->cliente_telefono }}» no parece un celular válido: WhatsApp te pedirá elegir el contacto.
                @else
                    No se registró celular: WhatsApp te pedirá elegir el contacto.
                @endif
            </p>
        @endunless

        <div class="grid grid-cols-3 gap-2 sm:gap-3">
            <a href="{{ route('cotizaciones.pdf', $cotizacion) }}" target="_blank" class="btn-secondary btn-lg !py-3 !px-2 !flex-col sm:!flex-row !gap-1 sm:!gap-2 text-xs sm:text-sm text-center">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Ver PDF
            </a>
            <a href="{{ route('cotizaciones.pdf', ['cotizacion' => $cotizacion, 'descargar' => 1]) }}" class="btn-secondary btn-lg !py-3 !px-2 !flex-col sm:!flex-row !gap-1 sm:!gap-2 text-xs sm:text-sm text-center">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Descargar PDF
            </a>
            <button type="button" x-data="{ copiado: false }"
                    @click="navigator.clipboard.writeText(@js($enlacePublico)).then(() => { copiado = true; setTimeout(() => copiado = false, 2000) })"
                    class="btn-secondary btn-lg !py-3 !px-2 !flex-col sm:!flex-row !gap-1 sm:!gap-2 text-xs sm:text-sm text-center">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                <span x-text="copiado ? '¡Copiado!' : 'Copiar enlace'"></span>
            </button>
        </div>
    </div>

    <div class="card-flush">
        <div class="p-5 border-b border-gray-100 grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Cliente</p>
                <p class="mt-1 font-medium text-gray-900">{{ $cotizacion->cliente_nombre ?: 'Cliente general' }}</p>
                @if($cotizacion->cliente_documento)
                    <p class="text-sm text-gray-500">{{ $cotizacion->tipo_documento }} {{ $cotizacion->cliente_documento }}</p>
                @endif
                @if($cotizacion->cliente_telefono)
                    <p class="text-sm text-gray-500">Cel. {{ $cotizacion->cliente_telefono }}</p>
                @endif
            </div>
            @if($cotizacion->validez_dias)
                <div class="sm:text-right">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Válida hasta</p>
                    <p class="mt-1 font-medium text-gray-900">{{ $cotizacion->valida_hasta?->format('d/m/Y') }}</p>
                    @if($cotizacion->valida_hasta?->isPast())<span class="badge badge-warning mt-1">Vencida</span>@endif
                </div>
            @endif
        </div>

        {{-- Celular: lista compacta --}}
        <ul class="sm:hidden divide-y divide-gray-100">
            @foreach($cotizacion->items as $item)
                <li class="flex items-start justify-between gap-3 px-5 py-3">
                    <div class="min-w-0">
                        <p class="text-sm text-gray-900 break-words">{{ $item['descripcion'] }}</p>
                        <p class="mt-0.5 text-xs text-gray-500 tabular-nums">{{ $cotizacion->cantidadTexto($item['cantidad']) }} × S/ {{ number_format($item['precio'], 2) }}</p>
                    </div>
                    <p class="shrink-0 text-sm font-medium text-gray-900 tabular-nums">S/ {{ number_format($item['importe'], 2) }}</p>
                </li>
            @endforeach
            <li class="flex items-center justify-between px-5 py-3 bg-gray-50">
                <span class="text-sm font-semibold text-gray-900">Total</span>
                <span class="text-lg font-semibold text-gray-900 tabular-nums">S/ {{ number_format($cotizacion->total, 2) }}</span>
            </li>
        </ul>

        {{-- Pantallas medianas y grandes: tabla --}}
        <table class="table hidden sm:table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th class="num">Cant.</th>
                    <th class="num">P. unit.</th>
                    <th class="num">Importe</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cotizacion->items as $item)
                    <tr>
                        <td class="text-gray-900">{{ $item['descripcion'] }}</td>
                        <td class="num">{{ $cotizacion->cantidadTexto($item['cantidad']) }}</td>
                        <td class="num">S/ {{ number_format($item['precio'], 2) }}</td>
                        <td class="num font-medium text-gray-900">S/ {{ number_format($item['importe'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-right font-semibold text-gray-900">Total</td>
                    <td class="num text-lg font-semibold text-gray-900">S/ {{ number_format($cotizacion->total, 2) }}</td>
                </tr>
            </tfoot>
        </table>
        <p class="px-5 pt-2 sm:pt-0 pb-4 text-right text-xs text-gray-500">SON: {{ $cotizacion->total_letras }}</p>

        @if($cotizacion->observaciones)
            <div class="px-5 pb-5">
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Observaciones</p>
                <p class="mt-1 text-sm text-gray-700 whitespace-pre-line">{{ $cotizacion->observaciones }}</p>
            </div>
        @endif
    </div>

    <div class="flex flex-wrap justify-between gap-3">
        <a href="{{ route('cotizaciones.create') }}" class="btn-primary">+ Nueva cotización</a>
        @if(in_array(auth()->user()->rol, ['admin', 'encargado']))
            <form method="POST" action="{{ route('cotizaciones.destroy', $cotizacion) }}"
                  data-confirm="¿Eliminar la cotización {{ $cotizacion->numero_formateado }}?" data-confirm-text="Eliminar" data-confirm-danger>
                @csrf
                @method('DELETE')
                <button class="btn-danger-soft">Eliminar</button>
            </form>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    /**
     * Comparte el PDF como archivo (Web Share API: Android/iPhone).
     * El PDF se descarga al abrir la página para que, al tocar el botón,
     * el menú Compartir se abra al instante (el navegador exige que sea
     * inmediatamente después del toque).
     */
    function compartirPdf(url, nombre) {
        return {
            soportado: false,
            cargando: false,
            archivo: null,

            init() {
                try {
                    const prueba = new File([''], nombre, { type: 'application/pdf' });
                    this.soportado = !!(navigator.canShare && navigator.canShare({ files: [prueba] }));
                } catch (e) {
                    this.soportado = false;
                }
                if (this.soportado) this.descargar().catch(() => {}); // si falla, se reintenta al tocar
            },

            async descargar() {
                if (this.archivo) return this.archivo;
                const res = await fetch(url, { credentials: 'same-origin' });
                if (!res.ok) throw new Error('No se pudo generar el PDF');
                this.archivo = new File([await res.blob()], nombre, { type: 'application/pdf' });
                return this.archivo;
            },

            async compartir() {
                try {
                    if (!this.archivo) {
                        this.cargando = true;
                        await this.descargar();
                    }
                    await navigator.share({ files: [this.archivo] });
                } catch (e) {
                    if (e?.name === 'AbortError') return; // el usuario cerró el menú
                    if (e?.name === 'NotAllowedError') {
                        // El PDF tardó en prepararse; ya está listo: un segundo toque lo envía
                        aviso('PDF listo. Toca otra vez "Enviar PDF por WhatsApp".', 'info');
                        return;
                    }
                    aviso('No se pudo compartir el PDF. Usa "Descargar PDF".', 'error', 6000);
                } finally {
                    this.cargando = false;
                }
            },
        };
    }
</script>
@endpush
