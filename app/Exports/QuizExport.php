<?php

namespace App\Exports;

use App\Models\Quiz;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class QuizExport implements FromView, ShouldAutoSize
{
    protected $quizId;

    public function __construct($quizId)
    {
        $this->quizId = $quizId;
    }

    public function view(): View
    {
        // Traemos el Quiz, sus preguntas, las opciones de cada pregunta 
        // y contamos las respuestas (votos) asociadas a cada opción.
        $quiz = Quiz::with(['questions.options' => function($query) {
            $query->withCount('answers');
        }])->findOrFail($this->quizId);

        return view('exports.quiz', [
            'quiz' => $quiz
        ]);
    }
}