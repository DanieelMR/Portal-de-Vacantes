<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostulacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vacantesPublicadas = \App\Models\Vacante::where('estado', 'publicada')->get();

        if ($vacantesPublicadas->isEmpty()) {
            $this->command->info('No hay vacantes publicadas para asignar postulaciones.');
            return;
        }

        foreach ($vacantesPublicadas as $vacante) {
            $numeroDePostulaciones = rand(1, 5);

            for ($i = 0; $i < $numeroDePostulaciones; $i++) {
                \App\Models\Postulacion::create([
                    'vacante_id' => $vacante->id,
                    'estudiante_nombre' => fake()->name(),
                    'estudiante_matricula' => 'S' . fake()->unique()->numberBetween(18000000, 24000000),
                    'estudiante_correo' => fake()->unique()->safeEmail(),
                    'estudiante_semestre' => rand(5, 9) . 'º Semestre',
                ]);
            }
        }
    }
}
