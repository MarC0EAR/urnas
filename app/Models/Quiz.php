<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $fillable = [
        'folio', 'title', 'description', 
        'fk_institution', 'fk_municipality', 'fk_shift', 
        'fk_user_creation', 'active'
    ];

    // Un Quiz tiene muchas Preguntas
    public function questions()
    {
        return $this->hasMany(Question::class, 'fk_quiz');
    }

    // Un Quiz pertenece a un Usuario (Creador)
    public function creator()
    {
        return $this->belongsTo(User::class, 'fk_user_creation');
    }
}