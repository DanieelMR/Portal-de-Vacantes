<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vacante>
 */
class VacanteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Datos de la Empresa
            'empresa_nombre' => $this->faker->company,
            'empresa_sector' => $this->faker->bs,
            'empresa_descripcion' => $this->faker->paragraph(3),
            'empresa_ubicacion' => $this->faker->address,
            'empresa_website' => $this->faker->optional()->url,

            // Datos del Reclutador
            'reclutador_nombre' => $this->faker->name,
            'reclutador_email' => $this->faker->safeEmail,
            'reclutador_telefono' => $this->faker->phoneNumber,
            'reclutador_linkedin' => $this->faker->optional()->url,

            // Detalles del Puesto
            'titulo' => $this->faker->jobTitle,
            'descripcion' => $this->faker->paragraph(5),
            'tipo' => $this->faker->randomElement(['servicio_social', 'residencia', 'bolsa_de_trabajo']),
            'habilidades' => implode(', ', $this->faker->words(5)),
            'requisitos_academicos' => 'Estudiante o egresado de carreras afines.',
            'duracion' => $this->faker->randomElement(['6 meses', '1 año', 'Indefinido']),
            'modalidad' => $this->faker->randomElement(['Presencial', 'Virtual', 'Híbrido']),
            'horario' => $this->faker->randomElement(['Tiempo Completo', 'Medio Tiempo', 'Flexible']),
            'numero_posiciones' => $this->faker->numberBetween(1, 3),

            // Beneficios
            'remuneracion_texto' => $this->faker->randomElement(['Apoyo económico mensual', 'Salario competitivo', null]),
            'beneficios_adicionales' => $this->faker->optional()->paragraph(1),

            // Proceso de Selección
            'documentos_requeridos' => 'CV, Historial Académico, Carta de presentación.',
            'proceso_seleccion' => $this->faker->paragraph(2),
            'fecha_inicio_estimada' => $this->faker->optional()->dateTimeBetween('+1 week', '+3 months'),

            // Metadatos del Sistema
            'estado' => 'publicada',
            'comentarios_adicionales' => $this->faker->optional()->sentence,
        ];
    }
}