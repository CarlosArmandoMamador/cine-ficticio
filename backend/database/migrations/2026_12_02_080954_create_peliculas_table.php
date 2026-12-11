<?php

use App\Enums\EstadoRegistro;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peliculas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('genero_id')->constrained('generos')->restrictOnDelete();
            $table->string('titulo', 150);
            $table->text('sinopsis');
            $table->unsignedSmallInteger('duracion'); // minutos
            $table->string('clasificacion', 5);
            $table->date('fecha_estreno');
            $table->string('estado', 20)->default(EstadoRegistro::Activo->value);
            $table->timestamps();

            $table->index(['estado', 'fecha_estreno']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peliculas');
    }
};