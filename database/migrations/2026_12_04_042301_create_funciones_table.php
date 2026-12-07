<?php

use App\Enums\EstadoFuncion;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('funciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelicula_id')->constrained('peliculas')->restrictOnDelete();
            $table->foreignId('sala_id')->constrained('salas')->restrictOnDelete();
            $table->dateTime('fecha_hora_inicio');
            $table->dateTime('fecha_hora_fin'); // inicio + duración + limpieza (D-45)
            $table->decimal('precio', 8, 2);
            $table->string('estado', 20)->default(EstadoFuncion::Programada->value);
            $table->timestamps();

            $table->index(['sala_id', 'fecha_hora_inicio', 'fecha_hora_fin']);
            $table->index(['pelicula_id', 'fecha_hora_inicio']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('funciones');
    }
};