<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Catedratico extends Model
{
    use HasFactory;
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
