<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UsuarioSeeder::class,
            GeneroSeeder::class,
            PeliculaSeeder::class,
            SalaSeeder::class,
            FuncionSeeder::class,
        ]);
    }
}