<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    protected $fillable = [
        'fk_quiz', 'fk_question', 'fk_option', 'fk_user', 'is_correct'
    ];

    // Relaciones para saber quién respondió qué
    public function user() { return $this->belongsTo(User::class, 'fk_user'); }
    public function quiz() { return $this->belongsTo(Quiz::class, 'fk_quiz'); }
    public function question() { return $this->belongsTo(Question::class, 'fk_question'); }
    public function option() { return $this->belongsTo(Option::class, 'fk_option'); }
}