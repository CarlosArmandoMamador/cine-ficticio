<?php

namespace Database\Seeders;

use App\Enums\Clasificacion;
use App\Enums\EstadoRegistro;
use App\Models\Genero;
use App\Models\Pelicula;
use Illuminate\Database\Seeder;

class PeliculaSeeder extends Seeder
{
    public function run(): void
    {
        $peliculas = [
            ['El Faro de Cristal', 'Aventura', 'Una joven cartógrafa descubre un faro que revela rutas marítimas olvidadas y debe protegerlo de una expedición rival.', 118, Clasificacion::A, '2026-10-15', EstadoRegistro::Activo],
            ['Código Meridiano', 'Acción', 'Una agente de logística descubre que su último envío esconde un plan para apagar las comunicaciones de toda una ciudad.', 124, Clasificacion::B15, '2026-11-05', EstadoRegistro::Activo],
            ['La Última Estación Lunar', 'Ciencia ficción', 'La tripulación de una base lunar recibe una señal que nadie debería poder emitir y debe decidir si responderla.', 135, Clasificacion::B, '2026-09-20', EstadoRegistro::Activo],
            ['Tres Bodas y un Apagón', 'Comedia', 'Tres familias comparten un salón de fiestas y una noche sin luz que convierte todo en un enredo inolvidable.', 98, Clasificacion::A, '2026-11-20', EstadoRegistro::Activo],
            ['Cartas desde el Puerto', 'Drama', 'Dos hermanos que no se hablan desde hace años se reencuentran al heredar las cartas de su padre marino.', 112, Clasificacion::B, '2026-08-10', EstadoRegistro::Activo],
            ['La Casa del Eco', 'Terror', 'Una familia se muda a una casa donde cada sonido regresa unos segundos antes de que alguien lo produzca.', 101, Clasificacion::C, '2026-10-31', EstadoRegistro::Activo],
            ['Pequeños Exploradores del Mar', 'Animación', 'Un pulpo curioso y una tortuga despistada buscan el origen de una canción que suena desde el fondo del océano.', 88, Clasificacion::AA, '2026-07-04', EstadoRegistro::Activo],
            ['Carrera Nocturna', 'Acción', 'Un grupo de mensajeros recorre una ciudad dormida para entregar un paquete antes del amanecer.', 107, Clasificacion::B, '2026-05-18', EstadoRegistro::Inactivo],
            ['Misión Estelar: Despertar', 'Ciencia ficción', 'Una nave dormida durante un siglo despierta a su tripulación con un mapa que ya no coincide con las estrellas.', 129, Clasificacion::A, '2027-01-22', EstadoRegistro::Activo],
            ['La Fiesta del Abuelo', 'Comedia', 'Los nietos organizan una sorpresa para el cumpleaños número noventa del abuelo y todo sale al revés.', 95, Clasificacion::A, '2026-12-05', EstadoRegistro::Activo],
        ];

        foreach ($peliculas as [$titulo, $genero, $sinopsis, $duracion, $clasificacion, $estreno, $estado]) {
            Pelicula::firstOrCreate(
                ['titulo' => $titulo],
                [
                    'genero_id' => Genero::where('nombre', $genero)->firstOrFail()->id,
                    'sinopsis' => $sinopsis,
                    'duracion' => $duracion,
                    'clasificacion' => $clasificacion,
                    'fecha_estreno' => $estreno,
                    'estado' => $estado,
                ]
            );
        }
    }
}