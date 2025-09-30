<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Carrera;

class CarreraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Carrera::create(['nombre' => 'Ingeniería Electrónica', 'siglas' => 'IE']);
        Carrera::create(['nombre' => 'Ingeniería Industrial', 'siglas' => 'II']);
        Carrera::create(['nombre' => 'Ingeniería Mecatrónica', 'siglas' => 'IM']);
        Carrera::create(['nombre' => 'Ingeniería en Sistemas Computacionales', 'siglas' => 'ISC']);
        Carrera::create(['nombre' => 'Ingeniería en Gestión Empresarial', 'siglas' => 'IGE']);
        Carrera::create(['nombre' => 'Ingeniería Civil', 'siglas' => 'IC']);
        Carrera::create(['nombre' => 'Contador Público', 'siglas' => 'CP']);
        Carrera::create(['nombre' => 'Maestría en Ingeniería Administrativa', 'siglas' => 'MIA']);
    }
}