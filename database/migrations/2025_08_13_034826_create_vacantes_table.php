<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vacantes', function (Blueprint $table) {
            $table->id();

            // Datos de la Empresa
            $table->string('empresa_nombre');
            $table->string('empresa_sector');
            $table->text('empresa_descripcion');
            $table->string('empresa_ubicacion');
            $table->string('empresa_website')->nullable();

            // Datos del Reclutador
            $table->string('reclutador_nombre');
            $table->string('reclutador_email');
            $table->string('reclutador_telefono');
            $table->string('reclutador_linkedin')->nullable();

            // Detalles del Puesto
            $table->string('titulo');
            $table->text('descripcion');
            $table->enum('tipo', ['servicio_social', 'residencia', 'bolsa_de_trabajo']);
            $table->text('habilidades');
            $table->text('requisitos_academicos');
            $table->string('duracion');
            $table->enum('modalidad', ['Presencial', 'Virtual', 'Híbrido']);
            $table->string('horario');
            $table->integer('numero_posiciones')->default(1);

            // Beneficios (Campo sensible separado)
            $table->string('remuneracion_texto')->nullable();
            $table->text('beneficios_adicionales')->nullable();

            // Proceso de Selección
            $table->text('documentos_requeridos');
            $table->text('proceso_seleccion');
            $table->date('fecha_inicio_estimada')->nullable();

            // Metadatos del Sistema
            $table->enum('estado', ['pendiente', 'publicada', 'rechazada', 'cerrada'])->default('pendiente');
            $table->text('comentarios_adicionales')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacantes');
    }
};
