<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicLevel extends Model
{
    protected $table = 'academic_levels'; // Forzamos el nombre de la tabla por si acaso

    protected $fillable = [
        'academic_level',
        'active'
    ];
}