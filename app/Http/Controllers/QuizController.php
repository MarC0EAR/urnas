<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Bitacora;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Exports\QuizExport;
use Maatwebsite\Excel\Facades\Excel;

class QuizController extends Controller
{
    // ==========================================
    // AYUDANTES PARA IMÁGENES EN PUBLIC/IMG
    // ==========================================

    private function uploadQuizImage($file, string $folder): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = time() . '_' . Str::random(8) . '.' . $ext;
        $destinationPath = public_path("img/{$folder}");

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $file->move($destinationPath, $filename);

        return "img/{$folder}/" . $filename;
    }

    private function deleteQuizImage(?string $path): void
    {
        if (empty($path)) {
            return;
        }

        if (str_starts_with($path, 'img/')) {
            $fullPath = public_path($path);
            if (file_exists($fullPath)) {
                @unlink($fullPath);
            }
        } else {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Si existen imágenes guardadas previamente en storage/app/public,
     * las copia automáticamente a public/img/ y actualiza su ruta para que se vean.
     */
    private function migrarImagenesLegacy(Quiz $quiz): void
    {
        foreach ($quiz->questions as $question) {
            if (!empty($question->question_image) && !str_starts_with($question->question_image, 'img/')) {
                $oldFile = storage_path('app/public/' . $question->question_image);
                $newRelativePath = 'img/' . ltrim($question->question_image, '/');
                $newFile = public_path($newRelativePath);

                if (file_exists($oldFile)) {
                    $dir = dirname($newFile);
                    if (!file_exists($dir)) {
                        mkdir($dir, 0755, true);
                    }
                    @copy($oldFile, $newFile);
                    DB::table('questions')->where('id', $question->id)->update(['question_image' => $newRelativePath]);
                    $question->question_image = $newRelativePath;
                }
            }

            foreach ($question->options as $option) {
                if (!empty($option->option_image) && !str_starts_with($option->option_image, 'img/')) {
                    $oldOptFile = storage_path('app/public/' . $option->option_image);
                    $newOptRelativePath = 'img/' . ltrim($option->option_image, '/');
                    $newOptFile = public_path($newOptRelativePath);

                    if (file_exists($oldOptFile)) {
                        $dir = dirname($newOptFile);
                        if (!file_exists($dir)) {
                            mkdir($dir, 0755, true);
                        }
                        @copy($oldOptFile, $newOptFile);
                        DB::table('options')->where('id', $option->id)->update(['option_image' => $newOptRelativePath]);
                        $option->option_image = $newOptRelativePath;
                    }
                }
            }
        }
    }

    // ==========================================
    // MÓDULO DE CONSULTAS (QUIZZES)
    // ==========================================

    public function index(Request $request)
    {
        $verInactivos = $request->get('estado') == 'inactivos';
        
        $quizzes = DB::table('quizzes')
            ->leftJoin('users', 'quizzes.fk_user_creation', '=', 'users.id')
            ->leftJoin('institutions', 'quizzes.fk_institution', '=', 'institutions.id')
            ->leftJoin('municipalities as mun_inst', 'institutions.fk_municipality', '=', 'mun_inst.id')
            ->leftJoin('municipalities as mun_quiz', 'quizzes.fk_municipality', '=', 'mun_quiz.id')
            ->select(
                'quizzes.*',
                'users.name as creator_name',
                'institutions.name as institution_name',
                DB::raw('COALESCE(mun_inst.municipality, mun_quiz.municipality) as municipality_name')
            )
            ->where('quizzes.active', !$verInactivos ? 1 : 0)
            ->orderBy('quizzes.created_at', 'desc')
            ->get();
        
        return view('quizzes.index', compact('quizzes', 'verInactivos'));
    }

    public function create()
    {
        $folio = strtoupper(Str::random(6));

        try {
            $instituciones = DB::table('institutions')->where('active', 1)->get();
            $municipios = DB::table('municipalities')->where('active', 1)->where('fk_id_state', 1)->get();
            $turnos = DB::table('shifts')->where('active', 1)->get();
        } catch (\Exception $e) {
            $instituciones = collect();
            $municipios = collect();
            $turnos = collect();
        }

        return view('quizzes.create', compact('folio', 'instituciones', 'municipios', 'turnos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'folio'           => 'required|unique:quizzes,folio',
            'title'           => 'required|string|max:255',
            'description'     => 'nullable|string',
            'fk_institution'  => 'nullable|integer',
            'fk_municipality' => 'nullable|integer',
            'fk_shift'        => 'nullable|integer',
        ]);

        $quiz = Quiz::create([
            'folio'            => $request->folio,
            'title'            => $request->title,
            'description'      => $request->description,
            'fk_institution'   => $request->fk_institution,
            'fk_municipality'  => $request->fk_municipality,
            'fk_shift'         => $request->fk_shift,
            'fk_user_creation' => Auth::id(),
            'active'           => 1,
        ]);

        Bitacora::registrarAccion('CREACION', Auth::id(), 'quizzes', $quiz->id, null, [
            'folio'  => $quiz->folio, 
            'title'  => $quiz->title, 
            'active' => 1
        ]);

        return redirect()->route('quizzes.show', $quiz->id)
                         ->with('success', 'Consulta creada exitosamente. Ahora puedes agregar las preguntas.');
    }

    public function show($id)
    {
        $quiz = Quiz::with(['questions.options', 'creator'])->findOrFail($id);
        $this->migrarImagenesLegacy($quiz);

        return view('quizzes.show', compact('quiz'));
    }

    public function storeQuestion(Request $request, $quizId)
    {
        $quiz = Quiz::findOrFail($quizId);

        $request->validate([
            'question_text'     => 'nullable|string|required_without:question_image',
            'question_image'    => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,bmp,svg,avif|max:4096|required_without:question_text',
            'options_text'      => 'required|array|min:2',
            'options_text.*'    => 'nullable|string|max:255',
            'options_image.*'   => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,bmp,svg,avif|max:4096',
            'has_correct'       => 'nullable|boolean',
            'correct_options'   => 'nullable|array',
            'correct_options.*' => 'integer|min:0',
        ]);

        $options = collect($request->options_text)
            ->map(fn ($text) => trim((string) $text))
            ->filter(fn ($text) => $text !== '');

        if ($options->count() < 2) {
            return back()->withErrors(['options_text' => 'Debes capturar al menos 2 opciones con texto.'])->withInput();
        }

        $hasCorrect = $request->boolean('has_correct');
        $correctIdx = collect($request->input('correct_options', []))->map(fn ($i) => (int) $i);

        if ($hasCorrect && $options->keys()->intersect($correctIdx)->isEmpty()) {
            return back()->withErrors(['correct_options' => 'Marcaste que la pregunta tiene respuesta correcta, pero no seleccionaste ninguna opción como correcta.'])->withInput();
        }

        $imagePath = null;
        if ($request->hasFile('question_image')) {
            $imagePath = $this->uploadQuizImage($request->file('question_image'), 'quiz_images');
        }

        $question = null;

        DB::transaction(function () use ($quiz, $request, $imagePath, $options, $hasCorrect, $correctIdx, &$question) {
            $question = \App\Models\Question::create([
                'fk_quiz'        => $quiz->id,
                'question_text'  => $request->question_text,
                'question_image' => $imagePath,
                'active'         => 1,
            ]);

            foreach ($options as $i => $text) {
                $optImagePath = null;
                if ($request->hasFile("options_image.$i")) {
                    $optImagePath = $this->uploadQuizImage($request->file("options_image.$i"), 'quiz_options');
                }

                \App\Models\Option::create([
                    'fk_question'  => $question->id,
                    'option_text'  => $text,
                    'option_image' => $optImagePath,
                    'is_correct'   => ($hasCorrect && $correctIdx->contains($i)) ? 1 : 0,
                    'active'       => 1,
                ]);
            }
        });

        Bitacora::registrarAccion('CREACION', Auth::id(), 'questions', $question->id, null, [
            'fk_quiz'        => $quiz->id,
            'question_text'  => $question->question_text,
            'question_image' => $question->question_image,
            'options'        => $question->options()->get(['option_text', 'option_image', 'is_correct'])->toArray(),
        ]);

        return redirect()->route('quizzes.show', $quiz->id)->with('success', '¡Pregunta agregada con éxito!');
    }

    public function updateQuestion(Request $request, $quizId, $questionId)
    {
        $quiz = Quiz::findOrFail($quizId);
        $question = \App\Models\Question::where('fk_quiz', $quiz->id)->findOrFail($questionId);

        $request->validate([
            'question_text'       => 'nullable|string',
            'question_image'      => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,bmp,svg,avif|max:4096',
            'options_text'        => 'required|array|min:2',
            'options_text.*'      => 'nullable|string|max:255',
            'options_image.*'     => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,bmp,svg,avif|max:4096',
            'old_options_image.*' => 'nullable|string',
            'has_correct'         => 'nullable|boolean',
            'correct_options'     => 'nullable|array',
            'correct_options.*'   => 'integer|min:0',
        ]);

        $tendraImagen = $request->hasFile('question_image') || !empty($question->question_image);
        if (trim((string) $request->question_text) === '' && !$tendraImagen) {
            return back()->withErrors(['question_text' => 'La pregunta necesita texto o una imagen.'])->withInput();
        }

        $options = collect($request->options_text)
            ->map(fn ($text) => trim((string) $text))
            ->filter(fn ($text) => $text !== '');

        if ($options->count() < 2) {
            return back()->withErrors(['options_text' => 'Debes capturar al menos 2 opciones con texto.'])->withInput();
        }

        $hasCorrect = $request->boolean('has_correct');
        $correctIdx = collect($request->input('correct_options', []))->map(fn ($i) => (int) $i);

        if ($hasCorrect && $options->keys()->intersect($correctIdx)->isEmpty()) {
            return back()->withErrors(['correct_options' => 'Marcaste que la pregunta tiene respuesta correcta, pero no seleccionaste ninguna opción como correcta.'])->withInput();
        }

        $old_values = [
            'question_text'  => $question->question_text,
            'question_image' => $question->question_image,
            'options'        => $question->options()->get(['option_text', 'option_image', 'is_correct'])->toArray(),
        ];

        DB::transaction(function () use ($request, $question, $options, $hasCorrect, $correctIdx) {
            if ($request->hasFile('question_image')) {
                $this->deleteQuizImage($question->question_image);
                $question->question_image = $this->uploadQuizImage($request->file('question_image'), 'quiz_images');
            }

            $question->question_text = $request->question_text;
            $question->save();

            $question->options()->delete();

            foreach ($options as $i => $text) {
                $optImagePath = $request->old_options_image[$i] ?? null;
                
                if ($request->hasFile("options_image.$i")) {
                    $optImagePath = $this->uploadQuizImage($request->file("options_image.$i"), 'quiz_options');
                }

                \App\Models\Option::create([
                    'fk_question'  => $question->id,
                    'option_text'  => $text,
                    'option_image' => $optImagePath,
                    'is_correct'   => ($hasCorrect && $correctIdx->contains($i)) ? 1 : 0,
                    'active'       => 1,
                ]);
            }
        });

        Bitacora::registrarAccion('ACTUALIZACION', Auth::id(), 'questions', $question->id, $old_values, [
            'question_text'  => $question->question_text,
            'question_image' => $question->question_image,
            'options'        => $question->options()->get(['option_text', 'option_image', 'is_correct'])->toArray(),
        ]);

        return redirect()->route('quizzes.show', $quiz->id)->with('success', '¡Pregunta actualizada con éxito!');
    }

    public function destroyQuestion(Request $request, $quizId, $questionId)
    {
        $quiz = Quiz::findOrFail($quizId);
        $question = \App\Models\Question::where('fk_quiz', $quiz->id)->findOrFail($questionId);

        $old_values = [
            'question_text'  => $question->question_text,
            'question_image' => $question->question_image,
            'options'        => $question->options()->get(['option_text', 'option_image', 'is_correct'])->toArray(),
        ];

        DB::transaction(function () use ($question) {
            $this->deleteQuizImage($question->question_image);

            foreach ($question->options as $opt) {
                $this->deleteQuizImage($opt->option_image);
            }

            $question->options()->delete();
            $question->delete();
        });

        Bitacora::registrarAccion('BORRADO', Auth::id(), 'questions', $questionId, $old_values, null);

        return redirect()->route('quizzes.show', $quizId)->with('success', 'Pregunta eliminada correctamente.');
    }

    public function destroy(Request $request, $id)
    {
        $quiz = Quiz::findOrFail($id);
        $quiz->active = 0;
        $quiz->save();

        Bitacora::registrarAccion('DESACTIVACION', Auth::id(), 'quizzes', $quiz->id, ['active' => 1], ['active' => 0]);

        return redirect()->route('quizzes.index')->with('success', 'Consulta desactivada. Pasó a la lista de inactivas.');
    }

    public function activar(Request $request, $id)
    {
        $quiz = Quiz::findOrFail($id);
        $quiz->active = 1;
        $quiz->save();

        Bitacora::registrarAccion('ACTIVACION', Auth::id(), 'quizzes', $quiz->id, ['active' => 0], ['active' => 1]);

        return redirect()->route('quizzes.index', ['estado' => 'inactivos'])->with('success', 'Consulta reactivada. Volvió a la lista principal.');
    }

    public function edit($id)
    {
        $quiz = Quiz::findOrFail($id);

        try {
            $instituciones = DB::table('institutions')->where('active', 1)->get();
            $municipios = DB::table('municipalities')->where('active', 1)->where('fk_id_state', 1)->get();
            $turnos = DB::table('shifts')->where('active', 1)->get();
        } catch (\Exception $e) {
            $instituciones = collect();
            $municipios = collect();
            $turnos = collect();
        }

        return view('quizzes.edit', compact('quiz', 'instituciones', 'municipios', 'turnos'));
    }

    public function update(Request $request, $id)
    {
        $quiz = Quiz::findOrFail($id);

        $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'nullable|string',
            'fk_institution'  => 'nullable|integer',
            'fk_municipality' => 'nullable|integer',
            'fk_shift'        => 'nullable|integer',
        ]);

        $old_values = [
            'title'           => $quiz->title,
            'description'     => $quiz->description,
            'fk_institution'  => $quiz->fk_institution,
            'fk_municipality' => $quiz->fk_municipality,
            'fk_shift'        => $quiz->fk_shift,
        ];

        $quiz->update([
            'title'           => $request->title,
            'description'     => $request->description,
            'fk_institution'  => $request->fk_institution,
            'fk_municipality' => $request->fk_municipality,
            'fk_shift'        => $request->fk_shift,
        ]);

        $new_values = [
            'title'           => $request->title,
            'description'     => $request->description,
            'fk_institution'  => $request->fk_institution,
            'fk_municipality' => $request->fk_municipality,
            'fk_shift'        => $request->fk_shift,
        ];

        Bitacora::registrarAccion('ACTUALIZACION', Auth::id(), 'quizzes', $quiz->id, $old_values, $new_values);

        return redirect()->route('quizzes.index')->with('success', 'Consulta actualizada correctamente.');
    }

    public function export($id)
    {
        $quiz = Quiz::findOrFail($id);
        
        $fileName = 'Resultados_' . Str::slug($quiz->folio) . '.xlsx';

        Bitacora::registrarAccion(
            'EXPORTAR_EXEL', 
            auth()->id(), 
            'quizzes', 
            $quiz->id, 
            null, 
            ['file_exported' => $fileName, 'format' => 'xlsx']
        );

        return Excel::download(new QuizExport($id), $fileName);
    }

    public function publicIndex()
    {
        $quizzes = Quiz::where('active', 1)->orderBy('created_at', 'desc')->get();
        return view('quizzes.public_index', compact('quizzes'));
    }

    public function acceso(Request $request)
    {
        $request->validate([
            'folio' => 'required|string|max:255'
        ]);

        $quiz = Quiz::where('folio', $request->folio)->where('active', 1)->first();

        if (!$quiz) {
            return back()->withErrors(['folio' => 'El código ingresado no existe o la consulta ha finalizado.'])->withInput();
        }

        Bitacora::registrarAccion('APERTURA_ENCUESTA', Auth::id(), 'quizzes', $quiz->id, null, [
            'folio'  => $quiz->folio,
            'accion' => 'Inicio de recolección de respuestas en modo Kiosco'
        ]);

        return redirect()->route('quizzes.responder', $quiz->folio);
    }

    public function guardarRespuestas(Request $request, $quizId)
    {
        $quiz = Quiz::findOrFail($quizId);
        $userId = Auth::id();

        $request->validate([
            'respuestas' => 'required|array',
        ]);

        $respuestasData = [];
        $bitacoraValues = [];

        foreach ($request->respuestas as $questionId => $optionId) {
            
            $isCorrect = DB::table('options')
                ->where('id', $optionId)
                ->value('is_correct') ?? 0;

            $respuestasData[] = [
                'fk_quiz'     => $quiz->id,
                'fk_question' => $questionId,
                'fk_option'   => $optionId,
                'fk_user'     => $userId,
                'is_correct'  => $isCorrect,
                'created_at'  => now(),
                'updated_at'  => now(),
            ];

            $bitacoraValues[] = [
                'pregunta_id' => $questionId,
                'opcion_id'   => $optionId,
                'es_correcta' => $isCorrect
            ];
        }

        if (!empty($respuestasData)) {
            DB::table('answers')->insert($respuestasData);

            Bitacora::registrarAccion(
                'CREACION', 
                $userId, 
                'answers', 
                $quiz->id, 
                null, 
                [
                    'folio_consulta'   => $quiz->folio,
                    'total_respuestas' => count($respuestasData),
                    'detalle'          => $bitacoraValues
                ]
            );
        }

        return redirect()->route('quizzes.responder', $quiz->folio)
            ->with('success', '¡Respuestas guardadas! La pantalla está lista para el siguiente participante.');
    }

    public function responder($folio)
    {
        $quiz = Quiz::where('folio', $folio)->where('active', 1)
            ->with(['questions' => function($query) {
                $query->where('active', 1)->with(['options' => function($q) {
                    $q->where('active', 1);
                }]);
            }])->firstOrFail();

        $this->migrarImagenesLegacy($quiz);

        return view('quizzes.responder', compact('quiz'));
    }

    public function salirKiosco(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
            'quiz_id'  => 'required|integer' 
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && in_array($user->fk_user_type, [1, 2]) && Hash::check($request->password, $user->password)) {
            Bitacora::registrarAccion('CLAUSURA_ENCUESTA', $user->id, 'quizzes', $request->quiz_id, null, [
                'accion' => 'Clausura de la consulta y salida del Kiosco autorizada'
            ]);

            return redirect()->route('quizzes.public_index');
        }

        $operadorActual = Auth::id(); 
        Bitacora::registrarAccion('INICIO_FALLIDO', $user ? $user->id : $operadorActual, 'quizzes', $request->quiz_id, null, [
            'intento_email' => $request->email,
            'motivo'        => 'Intento fallido de cerrar el Kiosco (Credenciales inválidas)'
        ]);

        return back()->withErrors(['salida' => 'Acceso denegado. Credenciales inválidas o sin privilegios de administrador.']);
    }
}