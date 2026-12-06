<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Cotizaciones provisionales: ítems escritos a mano, sin control de inventario
 * y sin efecto en Finanzas. Se pueden enviar por WhatsApp al cliente.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('cotizaciones')) {
            return;
        }

        Schema::create('cotizaciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('empresa_id');
            $table->unsignedInteger('numero');
            $table->string('cliente_documento', 15)->nullable()->index();
            $table->string('cliente_nombre', 150)->nullable();
            $table->string('cliente_telefono', 20)->nullable();
            $table->json('items');
            $table->decimal('total', 12, 2)->default(0);
            $table->unsignedSmallInteger('validez_dias')->default(7);
            $table->string('observaciones', 500)->nullable();
            $table->unsignedBigInteger('usuario_id')->nullable();
            $table->dateTime('fecha');
            $table->timestamps();

            $table->unique(['empresa_id', 'numero']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cotizaciones');
    }
};
