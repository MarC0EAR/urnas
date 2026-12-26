<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Option extends Model
{
    protected $fillable = [
        'fk_question', 'option_text', 'option_image', 'is_correct', 'active'
    ];

    // Una Opción pertenece a una Pregunta
    public function question()
    {
        return $this->belongsTo(Question::class, 'fk_question');
    }

    // NUEVO: Una opción tiene muchas respuestas (votos)
    public function answers()
    {
        return $this->hasMany(Answer::class, 'fk_option');
    }
}