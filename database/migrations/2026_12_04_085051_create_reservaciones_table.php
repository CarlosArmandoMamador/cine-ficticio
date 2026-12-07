<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservaciones', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->id();
            $table->unsignedBigInteger('cliente_id')->nullable();
            $table->string('nombre_comprador', 150)->nullable();
            $table->unsignedBigInteger('funcion_id');
            $table->string('codigo', 8)->unique();
            $table->dateTime('fecha_reservacion');
            $table->string('estado', 20)->default('pendiente');
            $table->decimal('total', 10, 2);
            $table->dateTime('expira_en');
            $table->dateTime('validada_en')->nullable();
            $table->unsignedBigInteger('validada_por')->nullable();
            $table->timestamps();

            // Sin ON DELETE ni ON UPDATE: cliente_id va dentro de un CHECK (ver abajo).
            $table->foreign('cliente_id')->references('id')->on('clientes');
            $table->foreign('funcion_id')->references('id')->on('funciones');
            $table->foreign('validada_por')->references('id')->on('usuarios');

            // Necesario para la clave foránea compuesta de reservacion_asientos (D-03).
            $table->unique(['id', 'funcion_id']);

            $table->index(['funcion_id', 'estado']);
            $table->index(['cliente_id', 'fecha_reservacion']);
            $table->index(['estado', 'expira_en']);
        });

        // D-05: toda reservación tiene un cliente o un nombre de comprador.
        DB::statement(
            'ALTER TABLE reservaciones ADD CONSTRAINT chk_reservaciones_comprador '
            .'CHECK (cliente_id IS NOT NULL OR nombre_comprador IS NOT NULL)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('reservaciones');
    }
};