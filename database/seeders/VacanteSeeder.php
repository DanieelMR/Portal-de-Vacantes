<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vacante;
use App\Models\Carrera;

class VacanteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $carreras = Carrera::all();

        // Crear 3 vacantes de Servicio Social (Publicadas)
        Vacante::factory()->count(3)->create(['tipo' => 'servicio_social', 'estado' => 'publicada'])
            ->each(function ($vacante) use ($carreras) {
                $vacante->carreras()->attach($carreras->random(rand(1, 3))->pluck('id')->toArray());
            });

        // Crear 3 vacantes de Residencia (Publicadas)
        Vacante::factory()->count(3)->create(['tipo' => 'residencia', 'estado' => 'publicada'])
            ->each(function ($vacante) use ($carreras) {
                $vacante->carreras()->attach($carreras->random(rand(1, 3))->pluck('id')->toArray());
            });

        // Crear 3 vacantes de Bolsa de Trabajo (Publicadas)
        Vacante::factory()->count(3)->create(['tipo' => 'bolsa_de_trabajo', 'estado' => 'publicada'])
            ->each(function ($vacante) use ($carreras) {
                $vacante->carreras()->attach($carreras->random(rand(1, 3))->pluck('id')->toArray());
            });

        // Crear 5 vacantes pendientes
        Vacante::factory()->count(5)->create(['estado' => 'pendiente'])
            ->each(function ($vacante) use ($carreras) {
                $vacante->carreras()->attach($carreras->random(rand(1, 3))->pluck('id')->toArray());
            });
    }
}