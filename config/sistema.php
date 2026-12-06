<?php

/*
|--------------------------------------------------------------------------
| Opciones del sistema
|--------------------------------------------------------------------------
*/

return [

    /*
     * Los tickets rápidos (ventas escritas a mano, sin inventario) se suman
     * como ingresos en Finanzas. Cuando termines el inventariado y vendas
     * solo desde el Punto de venta, desactívalo con TICKETS_EN_FINANZAS=false
     * en el .env (y ejecuta "php artisan config:clear" si usas caché).
     */
    'tickets_en_finanzas' => (bool) env('TICKETS_EN_FINANZAS', true),

    /*
     * Incluir el enlace "Ver PDF" en el mensaje de WhatsApp de las cotizaciones.
     * Desactivado mientras Chrome marque multisoft.onrender.com como peligroso:
     * el mensaje dice que el PDF se envía a continuación. Cuando Google apruebe
     * el sitio (o uses un dominio propio), activa COTIZACION_ENLACE_PDF=true.
     */
    'cotizacion_enlace_pdf' => filter_var(env('COTIZACION_ENLACE_PDF', false), FILTER_VALIDATE_BOOL),

];
