<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sala_id')->constrained('salas')->restrictOnDelete();
            $table->string('fila', 2);
            $table->unsignedTinyInteger('numero');
            $table->string('tipo', 15)->default('estandar');
            $table->string('estado', 10)->default('activo');
            $table->timestamps();

            $table->unique(['sala_id', 'fila', 'numero']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asientos');
    }
};