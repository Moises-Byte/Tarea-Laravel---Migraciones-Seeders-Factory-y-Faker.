<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Curso extends Model
{
    use HasFactory;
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
