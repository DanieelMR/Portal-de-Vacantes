<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Vacante;

class Carrera extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'siglas',
    ];

    public function vacantes()
    {
        return $this->belongsToMany(Vacante::class, 'carrera_vacante');
    }
}
