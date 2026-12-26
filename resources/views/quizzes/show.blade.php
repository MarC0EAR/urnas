<x-app-layout>
    <div class="min-h-screen bg-[#fbfbfb] bg-pattern pb-12">
        
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 pt-8">
            <!-- Encabezado -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                <div class="flex items-center gap-4">
                    <a href="{{ route('quizzes.index') }}" class="neo-btn-sm flex items-center justify-center bg-white" style="width: 42px; height: 42px; border: 3px solid var(--iee-purple); color: var(--iee-purple); box-shadow: 3px 3px 0px var(--iee-gold); border-radius: 8px;" title="Volver">
                        <i class="bi bi-arrow-left text-xl"></i>
                    </a>
                    <div>
                        <span class="bg-yellow-300 border-2 border-black px-2 py-0.5 text-xs font-black font-mono shadow-[2px_2px_0px_black]">PIN: {{ $quiz->folio }}</span>
                        <h2 class="font-montserrat font-black text-3xl text-[var(--iee-purple)] uppercase tracking-wider mb-0 mt-1" style="text-shadow: 2px 2px 0px var(--iee-gold);">
                            {{ $quiz->title }}
                        </h2>
                    </div>
                </div>
            </div>

            <!-- Mensajes de éxito / error -->
            @if(session('success'))
                <div class="bg-green-200 border-4 border-black rounded-xl p-4 shadow-[4px_4px_0px_black] mb-6 font-montserrat font-black text-sm uppercase">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-200 border-4 border-black rounded-xl p-4 shadow-[4px_4px_0px_black] mb-6 font-calibri font-bold">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Panel de Control del Quiz -->
            <div class="bg-white border-4 border-black rounded-xl p-6 shadow-[8px_8px_0px_black] mb-8">
                <p class="font-calibri text-lg text-gray-700 font-semibold mb-4">{{ $quiz->description ?: 'Sin descripción detallada.' }}</p>
                <div class="flex flex-wrap gap-4 text-sm font-bold border-t-2 border-black pt-4 text-gray-600">
                    <div><i class="bi bi-person-fill text-[#C126B8]"></i> Creado por: {{ $quiz->creator->name ?? 'Admin' }}</div>
                    <div><i class="bi bi-calendar-event text-[#C126B8]"></i> Fecha: {{ $quiz->created_at->format('d/m/Y H:i') }}</div>
                </div>
            </div>

            <!-- Formulario para Agregar Pregunta -->
            <div class="bg-white border-4 border-black rounded-xl p-6 shadow-[8px_8px_0px_black] mb-8">
                <h3 class="font-montserrat font-black text-xl uppercase mb-4 text-gray-800">
                    <i class="bi bi-plus-circle-fill me-2 text-[#C126B8]"></i> Agregar Nueva Pregunta o Sondeo
                </h3>

                <form action="{{ route('quizzes.questions.store', $quiz->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block font-montserrat font-black text-sm uppercase mb-2">Texto de la Pregunta / Enunciado (Opcional si usas imagen)</label>
                        <textarea name="question_text" rows="2" placeholder="Escribe aquí la pregunta..." class="w-full font-calibri border-3 border-black rounded-lg p-3 shadow-[3px_3px_0px_black] focus:ring-0">{{ old('question_text') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block font-montserrat font-black text-sm uppercase mb-2">Imagen de la Pregunta (Opcional)</label>
                        <input type="file" name="question_image" accept="image/*" class="w-full font-calibri border-3 border-black rounded-lg p-2 bg-gray-50 shadow-[3px_3px_0px_black]">
                    </div>

                    <div class="border-t-2 border-black my-4 pt-4">

                        <!-- Interruptor: ¿tiene respuesta correcta? -->
                        <label for="has-correct-toggle" class="flex items-center gap-3 cursor-pointer bg-green-100 border-2 border-black rounded-lg p-3 mb-4 shadow-[3px_3px_0px_black]">
                            <input type="checkbox" id="has-correct-toggle" name="has_correct" value="1" class="w-6 h-6 accent-green-600" {{ old('has_correct') ? 'checked' : '' }}>
                            <span class="font-montserrat font-black text-sm uppercase">
                                Esta pregunta tiene respuesta(s) correcta(s)
                                <span class="block font-calibri font-semibold normal-case text-gray-600 text-xs">Déjalo apagado si es un sondeo de opinión (sin respuestas correctas).</span>
                            </span>
                        </label>

                        <div class="flex justify-between items-center mb-3">
                            <label class="block font-montserrat font-black text-sm uppercase">Opciones de Respuesta</label>
                            <button type="button" id="add-option-btn" class="bg-yellow-300 hover:bg-yellow-400 text-black border-2 border-black px-3 py-1 font-black text-xs uppercase shadow-[2px_2px_0px_black] transition-transform active:translate-y-0.5 active:shadow-none">
                                <i class="bi bi-plus-lg me-1"></i> Agregar Opción (+)
                            </button>
                        </div>
                        
                        <!-- Contenedor dinámico de opciones -->
                        <div id="options-container" class="space-y-3"></div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="submit" class="bg-[var(--iee-purple)] hover:bg-[#a01f99] text-white border-3 border-black px-6 py-2.5 font-montserrat font-black uppercase text-sm shadow-[4px_4px_0px_black] transition-transform active:translate-y-1 active:shadow-none">
                            <i class="bi bi-save-fill me-1"></i> Guardar Pregunta
                        </button>
                    </div>
                </form>
            </div>

            <!-- Listado de Preguntas Registradas -->
            <div class="bg-white border-4 border-black rounded-xl p-6 shadow-[8px_8px_0px_black]">
                <h3 class="font-montserrat font-black text-2xl uppercase mb-6 border-b-4 border-black pb-4">
                    <i class="bi bi-question-circle-fill me-2 text-[#C126B8]"></i> Preguntas Registradas ({{ count($quiz->questions) }})
                </h3>

                @if(isset($quiz->questions) && count($quiz->questions) > 0)
                    @php $qIndex = 1; @endphp
                    @foreach($quiz->questions as $question)
                        @php
                            $tieneCorrecta = $question->options->contains('is_correct', 1);

                            $qImgUrl = !empty($question->question_image)
                                ? asset(str_starts_with($question->question_image, 'img/') ? $question->question_image : 'storage/' . $question->question_image)
                                : null;

                            // Datos que el botón "Editar" pasa a JavaScript para llenar el modal
                            $questionData = [
                                'id'                 => $question->id,
                                'question_text'      => $question->question_text,
                                'question_image_url' => $qImgUrl,
                                'has_correct'        => $tieneCorrecta,
                                'options'            => $question->options->map(function ($o) {
                                    $optUrl = !empty($o->option_image)
                                        ? asset(str_starts_with($o->option_image, 'img/') ? $o->option_image : 'storage/' . $o->option_image)
                                        : null;
                                    return [
                                        'text'       => $o->option_text, 
                                        'is_correct' => (bool) $o->is_correct,
                                        'image_url'  => $optUrl,
                                        'image_path' => $o->option_image
                                    ];
                                })->values()->all(),
                            ];
                        @endphp
                        <div class="border-3 border-black p-5 rounded-lg mb-4 bg-gray-50 shadow-[4px_4px_0px_black]">
                            <div class="flex justify-between items-start gap-3 mb-2">
                                <h4 class="font-montserrat font-black text-lg">Pregunta {{ $qIndex++ }}: {{ $question->question_text ?? '[Solo Imagen]' }}</h4>
                                @if($tieneCorrecta)
                                    <span class="shrink-0 bg-green-200 border-2 border-black px-2 py-0.5 text-xs font-black uppercase">
                                        <i class="bi bi-check-circle-fill"></i> Con respuesta correcta
                                    </span>
                                @else
                                    <span class="shrink-0 bg-gray-200 border-2 border-black px-2 py-0.5 text-xs font-black uppercase">
                                        <i class="bi bi-chat-square-text-fill"></i> Sondeo
                                    </span>
                                @endif
                            </div>
                            
                            @if($qImgUrl)
                                <div class="mb-3 flex justify-center">
                                    <img src="{{ $qImgUrl }}" alt="Imagen pregunta" class="h-32 border-2 border-black rounded shadow-[2px_2px_0px_black] object-contain bg-white p-1">
                                </div>
                            @endif

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2 mt-3">
                                @if(isset($question->options) && count($question->options) > 0)
                                    @foreach($question->options as $option)
                                        @php
                                            $optImgUrl = !empty($option->option_image)
                                                ? asset(str_starts_with($option->option_image, 'img/') ? $option->option_image : 'storage/' . $option->option_image)
                                                : null;
                                        @endphp
                                        <div class="p-2 border-2 border-black rounded flex items-center justify-between shadow-[2px_2px_0px_black] {{ $option->is_correct ? 'bg-green-200' : 'bg-white' }}">
                                            <span class="flex items-center gap-2">
                                                <i class="bi bi-dot"></i> {{ $option->option_text }}
                                                @if($optImgUrl)
                                                    <img src="{{ $optImgUrl }}" alt="Img" class="h-10 w-10 object-cover border border-black rounded shadow-[1px_1px_0px_black] bg-white">
                                                @endif
                                            </span>
                                            @if($option->is_correct)
                                                <span class="text-xs font-black uppercase text-green-800">
                                                    <i class="bi bi-check-circle-fill"></i> Correcta
                                                </span>
                                            @endif
                                        </div>
                                    @endforeach
                                @endif
                            </div>

                            <!-- Acciones: Editar / Borrar -->
                            <div class="flex justify-end gap-2 mt-4 pt-3 border-t-2 border-black">
                                <button type="button"
                                    class="edit-question-btn bg-blue-300 hover:bg-blue-400 text-black border-2 border-black px-3 py-1.5 font-black text-xs uppercase shadow-[2px_2px_0px_black] transition-transform active:translate-y-0.5 active:shadow-none"
                                    data-question="{{ json_encode($questionData) }}">
                                    <i class="bi bi-pencil-fill me-1"></i> Editar
                                </button>

                                <form action="{{ route('quizzes.questions.destroy',[$quiz->id, $question->id]) }}" method="POST" class="m-0 p-0 form-eliminar-sweet" data-mensaje="¿Seguro que deseas eliminar a esta pregunta?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-400 hover:bg-red-500 text-black border-2 border-black px-3 py-1.5 font-black text-xs uppercase shadow-[2px_2px_0px_black] transition-transform active:translate-y-0.5 active:shadow-none">
                                        <i class="bi bi-trash-fill me-1"></i> Borrar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-8 text-gray-500 font-bold">
                        <i class="bi bi-inbox text-4xl block mb-2"></i>
                        Aún no hay preguntas agregadas a esta consulta.
                    </div>
                @endif
            </div>

        </div>
    </div>

    <!-- Modal de Edición de Pregunta -->
    <div id="edit-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4">
        <div class="bg-white border-4 border-black rounded-xl p-6 shadow-[8px_8px_0px_black] w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-montserrat font-black text-xl uppercase text-gray-800">
                    <i class="bi bi-pencil-fill me-2 text-[#C126B8]"></i> Editar Pregunta
                </h3>
                <button type="button" id="edit-modal-close" class="text-2xl font-black leading-none px-2" title="Cerrar">&times;</button>
            </div>

            <form id="edit-form" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" value="PUT">

                <div class="mb-4">
                    <label class="block font-montserrat font-black text-sm uppercase mb-2">Texto de la Pregunta</label>
                    <textarea name="question_text" id="edit-question-text" rows="2" placeholder="Escribe aquí la pregunta..." class="w-full font-calibri border-3 border-black rounded-lg p-3 shadow-[3px_3px_0px_black] focus:ring-0"></textarea>
                </div>

                <div class="mb-4" id="edit-current-image-wrapper" style="display:none;">
                    <label class="block font-montserrat font-black text-sm uppercase mb-2">Imagen Actual</label>
                    <div class="flex justify-center">
                        <img id="edit-current-image" src="" alt="Imagen actual" class="h-32 border-2 border-black rounded shadow-[2px_2px_0px_black] object-contain bg-white p-1">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block font-montserrat font-black text-sm uppercase mb-2">
                        Reemplazar Imagen <span class="text-gray-400 text-xs normal-case">(déjalo vacío para conservar la actual)</span>
                    </label>
                    <input type="file" name="question_image" accept="image/*" class="w-full font-calibri border-3 border-black rounded-lg p-2 bg-gray-50 shadow-[3px_3px_0px_black]">
                </div>

                <div class="border-t-2 border-black my-4 pt-4">
                    <label for="edit-has-correct-toggle" class="flex items-center gap-3 cursor-pointer bg-green-100 border-2 border-black rounded-lg p-3 mb-4 shadow-[3px_3px_0px_black]">
                        <input type="checkbox" id="edit-has-correct-toggle" name="has_correct" value="1" class="w-6 h-6 accent-green-600">
                        <span class="font-montserrat font-black text-sm uppercase">
                            Esta pregunta tiene respuesta(s) correcta(s)
                            <span class="block font-calibri font-semibold normal-case text-gray-600 text-xs">Déjalo apagado si es un sondeo de opinión (sin respuestas correctas).</span>
                        </span>
                    </label>

                    <div class="flex justify-between items-center mb-3">
                        <label class="block font-montserrat font-black text-sm uppercase">Opciones de Respuesta</label>
                        <button type="button" id="edit-add-option-btn" class="bg-yellow-300 hover:bg-yellow-400 text-black border-2 border-black px-3 py-1 font-black text-xs uppercase shadow-[2px_2px_0px_black] transition-transform active:translate-y-0.5 active:shadow-none">
                            <i class="bi bi-plus-lg me-1"></i> Agregar Opción (+)
                        </button>
                    </div>

                    <div id="edit-options-container" class="space-y-3"></div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" id="edit-modal-cancel" class="bg-gray-200 hover:bg-gray-300 text-black border-3 border-black px-6 py-2.5 font-montserrat font-black uppercase text-sm shadow-[4px_4px_0px_black] transition-transform active:translate-y-1 active:shadow-none">
                        Cancelar
                    </button>
                    <button type="submit" class="bg-[var(--iee-purple)] hover:bg-[#a01f99] text-white border-3 border-black px-6 py-2.5 font-montserrat font-black uppercase text-sm shadow-[4px_4px_0px_black] transition-transform active:translate-y-1 active:shadow-none">
                        <i class="bi bi-save-fill me-1"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Configuración para app-custom.js (Blade variables) -->
    <script>
        window.QuizPreguntasConfig = {
            oldOptionsText: @json(old('options_text', ['', ''])),
            oldCorrectIdx: @json(array_map('intval', (array) old('correct_options', []))),
            editUpdateUrlTemplate: "{{ route('quizzes.questions.update', [$quiz->id, 'QUESTION_ID']) }}"
        };
    </script>
    
    <!-- Script unificado global -->
    <script src="{{ asset('js/app-custom.js') }}"></script>
</x-app-layout>