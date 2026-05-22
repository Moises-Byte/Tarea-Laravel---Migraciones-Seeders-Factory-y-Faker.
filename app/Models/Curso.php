<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $table = 'cursos';

    protected $fillable = [
        'catedratico_id',
        'nombre',
        'codigo',
        'creditos',
    ];

    public function catedratico()
    {
        return $this->belongsTo(Catedratico::class);
    }
}
