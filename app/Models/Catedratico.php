<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Catedratico extends Model
{
    protected $table = 'catedraticos';

    protected $fillable = [
        'nombre',
        'apellido',
        'telefono',
        'correo',
        'especialidad',
    ];

    public function cursos()
    {
        return $this->hasMany(Curso::class);
    }
}
