<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Carga los datos iniciales de la aplicación.
     */
    public function run(): void
    {
        $this->call(EquipoSeeder::class);
    }
}