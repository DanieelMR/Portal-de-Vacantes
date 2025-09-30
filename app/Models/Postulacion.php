<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Postulacion extends Model
{
    use HasFactory;

    protected $fillable = [
        'vacante_id',
        'estudiante_nombre',
        'estudiante_matricula',
        'estudiante_correo',
        'estudiante_semestre',
    ];

    public function vacante()
    {
        return $this->belongsTo(Vacante::class);
    }
}
