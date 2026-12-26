<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'fk_quiz', 'question_text', 'question_image', 'active'
    ];

    // Una Pregunta pertenece a un Quiz
    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'fk_quiz');
    }

    // Una Pregunta tiene muchas Opciones de respuesta
    public function options()
    {
        return $this->hasMany(Option::class, 'fk_question');
    }
}