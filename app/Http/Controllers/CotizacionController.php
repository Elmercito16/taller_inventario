<?php

namespace App\Http\Controllers;

use App\Models\Cotizacion;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;

/**
 * Cotizaciones provisionales: ítems escritos a mano, sin control de inventario
 * y sin efecto en Finanzas. Se envían al cliente por WhatsApp.
 */
class CotizacionController extends Controller
{
    public function index(Request $request)
    {
        $query = Cotizacion::query()->orderByDesc('fecha')->orderByDesc('id');

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($w) use ($q) {
                $w->whereLike('cliente_nombre', "%{$q}%")
                    ->orWhereLike('cliente_documento', "%{$q}%")
                    ->orWhereLike('cliente_telefono', "%{$q}%");
                $numero = (int) preg_replace('/\D/', '', $q);
                if ($numero > 0) {
                    $w->orWhere('numero', $numero);
                }
            });
        }
        if ($request->filled('desde')) {
            $query->where('fecha', '>=', Carbon::parse($request->desde)->startOfDay());
        }
        if ($request->filled('hasta')) {
            $query->where('fecha', '<=', Carbon::parse($request->hasta)->endOfDay());
        }

        $cotizaciones = $query->paginate(20)->withQueryString();

        return view('cotizaciones.index', compact('cotizaciones'));
    }

    public function create()
    {
        return view('cotizaciones.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cliente_documento' => ['nullable', 'regex:/^(\d{8}|\d{11})$/'],
            'cliente_nombre' => 'nullable|string|max:150',
            'cliente_telefono' => ['nullable', 'string', 'max:20', 'regex:/^\+?[\d\s\-]{6,20}$/'],
            'validez_dias' => 'nullable|integer|min:0|max:365',
            'observaciones' => 'nullable|string|max:500',
            'items' => 'required|array|min:1|max:100',
            'items.*.descripcion' => 'required|string|max:200',
            'items.*.cantidad' => 'required|numeric|gt:0|max:100000',
            'items.*.precio' => 'required|numeric|min:0|max:10000000',
        ], [
            'cliente_documento.regex' => 'El documento debe ser un DNI (8 dígitos) o RUC (11 dígitos).',
            'cliente_telefono.regex' => 'El teléfono solo puede tener números (ej.: 987654321).',
            'items.required' => 'Agrega al menos un producto.',
            'items.*.descripcion.required' => 'Cada producto necesita un nombre.',
            'items.*.cantidad.gt' => 'La cantidad debe ser mayor a 0.',
        ]);

        // El importe y el total SIEMPRE se calculan en el servidor
        $items = collect($validated['items'])->map(function ($item) {
            $cantidad = round((float) $item['cantidad'], 3);
            $precio = round((float) $item['precio'], 2);

            return [
                'descripcion' => trim($item['descripcion']),
                'cantidad' => $cantidad,
                'precio' => $precio,
                'importe' => round($cantidad * $precio, 2),
            ];
        })->values()->all();

        $empresaId = auth()->user()->empresa_id;
        $limpiar = fn ($v) => isset($v) && trim($v) !== '' ? trim($v) : null;

        $cotizacion = DB::transaction(fn () => Cotizacion::create([
            'numero' => Cotizacion::siguienteNumero($empresaId),
            'cliente_documento' => $validated['cliente_documento'] ?? null,
            'cliente_nombre' => $limpiar($validated['cliente_nombre'] ?? null),
            'cliente_telefono' => $limpiar($validated['cliente_telefono'] ?? null),
            'items' => $items,
            'total' => round(array_sum(array_column($items, 'importe')), 2),
            'validez_dias' => (int) ($validated['validez_dias'] ?? 7),
            'observaciones' => $limpiar($validated['observaciones'] ?? null),
            'usuario_id' => auth()->id(),
            'fecha' => now(),
        ]));

        return redirect()->route('cotizaciones.show', $cotizacion)
            ->with('success', "Cotización {$cotizacion->numero_formateado} guardada.");
    }

    public function show(Cotizacion $cotizacion)
    {
        $empresa = auth()->user()->empresa;
        $enlacePublico = $this->enlacePublico($cotizacion);
        // El enlace al PDF se incluye en el mensaje solo si está activado
        // (desactivado mientras Chrome marque el dominio como peligroso).
        $mensaje = $cotizacion->mensajeWhatsapp($empresa, config('sistema.cotizacion_enlace_pdf') ? $enlacePublico : null);
        $whatsapp = 'https://wa.me/' . ($cotizacion->whatsapp_numero ?? '') . '?text=' . rawurlencode($mensaje);

        return view('cotizaciones.show', compact('cotizacion', 'empresa', 'whatsapp', 'enlacePublico'));
    }

    /** PDF A4 de la cotización (?descargar=1 baja el archivo). */
    public function pdf(Request $request, Cotizacion $cotizacion)
    {
        return $this->respuestaPdf($cotizacion, auth()->user()->empresa, $request->boolean('descargar'));
    }

    /**
     * PDF que abre el cliente desde el enlace de WhatsApp (sin iniciar sesión).
     * La firma de la URL impide abrir cotizaciones cambiando el número.
     */
    public function publica(int $id)
    {
        $cotizacion = Cotizacion::withoutGlobalScope('tenant')->findOrFail($id);

        return $this->respuestaPdf($cotizacion, $cotizacion->empresa, false);
    }

    public function destroy(Cotizacion $cotizacion)
    {
        $numero = $cotizacion->numero_formateado;
        $cotizacion->delete();

        return redirect()->route('cotizaciones.index')->with('success', "Cotización {$numero} eliminada.");
    }

    private function respuestaPdf(Cotizacion $cotizacion, $empresa, bool $descargar)
    {
        $pdf = Pdf::loadView('cotizaciones.pdf', compact('cotizacion', 'empresa'))->setPaper('a4');
        $archivo = 'Cotizacion_' . $cotizacion->numero_formateado . '.pdf';

        return $descargar ? $pdf->download($archivo) : $pdf->stream($archivo);
    }

    private function enlacePublico(Cotizacion $cotizacion): string
    {
        return URL::signedRoute('cotizaciones.publica', ['id' => $cotizacion->id]);
    }
}
