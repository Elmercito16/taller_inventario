<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEmpresa;
use App\Support\Catalogos;
use App\Support\NumeroALetras;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Cotización provisional: ítems escritos a mano, sin control de inventario.
 * items: [{descripcion, cantidad, precio, importe}]
 */
class Cotizacion extends Model
{
    use BelongsToEmpresa;

    protected $table = 'cotizaciones';

    protected $fillable = [
        'empresa_id', 'numero', 'cliente_documento', 'cliente_nombre', 'cliente_telefono',
        'items', 'total', 'validez_dias', 'observaciones', 'usuario_id', 'fecha',
    ];

    protected $casts = [
        'items' => 'array',
        'total' => 'decimal:2',
        'validez_dias' => 'integer',
        'fecha' => 'datetime',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    /** Siguiente correlativo de la empresa (se llama dentro de una transacción). */
    public static function siguienteNumero(int $empresaId): int
    {
        // Se bloquea la última fila (PostgreSQL no admite FOR UPDATE con MAX()).
        $ultimo = DB::table('cotizaciones')
            ->where('empresa_id', $empresaId)
            ->orderByDesc('numero')
            ->lockForUpdate()
            ->value('numero');

        return ((int) $ultimo) + 1;
    }

    public function getNumeroFormateadoAttribute(): string
    {
        return 'COT-' . str_pad($this->numero, 6, '0', STR_PAD_LEFT);
    }

    public function getTipoDocumentoAttribute(): ?string
    {
        return match (strlen((string) $this->cliente_documento)) {
            8 => 'DNI',
            11 => 'RUC',
            default => null,
        };
    }

    public function getTotalLetrasAttribute(): string
    {
        return NumeroALetras::monto((float) $this->total);
    }

    public function getValidaHastaAttribute(): ?Carbon
    {
        return $this->fecha?->copy()->addDays($this->validez_dias ?: 0);
    }

    public function cantidadTexto($valor): string
    {
        return Catalogos::cantidad($valor);
    }

    /**
     * Número para wa.me: solo dígitos con código de país.
     * Un celular peruano de 9 dígitos (9XXXXXXXX) recibe el prefijo 51.
     */
    public function getWhatsappNumeroAttribute(): ?string
    {
        $digitos = preg_replace('/\D/', '', (string) $this->cliente_telefono);

        if ($digitos === '') {
            return null;
        }
        if (strlen($digitos) === 9 && str_starts_with($digitos, '9')) {
            return '51' . $digitos;
        }

        return strlen($digitos) >= 10 ? $digitos : null;
    }

    /** Texto del mensaje de WhatsApp (con enlace al PDF si se indica). */
    public function mensajeWhatsapp(?Empresa $empresa, ?string $enlacePdf = null): string
    {
        $negocio = $empresa?->nombre_comercial ?: $empresa?->nombre;
        $lineas = [];

        $lineas[] = 'Hola' . ($this->cliente_nombre ? ' ' . $this->cliente_nombre : '') . ', le enviamos su cotización:';
        $lineas[] = '';
        $lineas[] = '*COTIZACIÓN ' . $this->numero_formateado . '*' . ($negocio ? ' - ' . $negocio : '');
        $lineas[] = 'Fecha: ' . $this->fecha?->format('d/m/Y');
        $lineas[] = '';

        foreach ($this->items as $item) {
            $lineas[] = '• ' . $this->cantidadTexto($item['cantidad']) . ' x ' . $item['descripcion']
                . ' — S/ ' . number_format($item['importe'], 2);
        }

        $lineas[] = '';
        $lineas[] = '*TOTAL: S/ ' . number_format((float) $this->total, 2) . '*';

        if ($this->validez_dias) {
            $lineas[] = 'Válida hasta el ' . $this->valida_hasta?->format('d/m/Y') . '.';
        }
        if ($this->observaciones) {
            $lineas[] = 'Nota: ' . $this->observaciones;
        }
        $lineas[] = '';
        $lineas[] = $enlacePdf
            ? 'Ver PDF: ' . $enlacePdf
            : 'A continuación le envío la cotización en PDF.';

        return implode("\n", $lineas);
    }
}
