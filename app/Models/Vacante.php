<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Models\Carrera;
use App\Models\Postulacion;

class Vacante extends Model
{
    use HasFactory;

    protected $fillable = [
        'empresa_nombre',
        'empresa_sector',
        'empresa_descripcion',
        'empresa_ubicacion',
        'empresa_website',
        'reclutador_nombre',
        'reclutador_email',
        'reclutador_telefono',
        'reclutador_linkedin',
        'titulo',
        'descripcion',
        'tipo',
        'habilidades',
        'requisitos_academicos',
        'duracion',
        'modalidad',
        'horario',
        'numero_posiciones',
        'remuneracion_texto',
        'beneficios_adicionales',
        'documentos_requeridos',
        'proceso_seleccion',
        'fecha_inicio_estimada',
        'estado',
        'comentarios_adicionales',
    ];

    public function carreras()
    {
        return $this->belongsToMany(Carrera::class, 'carrera_vacante');
    }

    public function postulaciones(): HasMany
    {
        return $this->hasMany(Postulacion::class);
    }

    /**
     * Get the vacante's short description.
     */
    protected function descripcionCorta(): Attribute
    {
        return Attribute::make(
            get: fn () => Str::limit($this->descripcion, 100),
        );
    }
}
