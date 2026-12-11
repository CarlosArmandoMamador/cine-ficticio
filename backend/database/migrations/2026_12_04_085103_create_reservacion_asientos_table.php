<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservacion_asientos', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->id();
            $table->unsignedBigInteger('reservacion_id');
            $table->unsignedBigInteger('funcion_id');
            $table->unsignedBigInteger('asiento_id');
            $table->decimal('precio', 8, 2);
            // 1 mientras el asiento está retenido; NULL al liberarse (D-02). Nunca 0.
            $table->unsignedTinyInteger('activo')->nullable()->default(1);
            $table->timestamps();

            // D-03: la reservación y el asiento reservado deben ser de la misma función.
            $table->foreign(['reservacion_id', 'funcion_id'])
                ->references(['id', 'funcion_id'])
                ->on('reservaciones');
            $table->foreign('asiento_id')->references('id')->on('asientos');

            $table->index(['reservacion_id', 'funcion_id']);

            // RB-03: un asiento retenido (activo = 1) no se repite en una función.
            // Los NULL (liberados) pueden repetirse: así un asiento se vuelve a reservar.
            $table->unique(['funcion_id', 'asiento_id', 'activo'], 'ux_reservacion_asientos_activo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservacion_asientos');
    }
};