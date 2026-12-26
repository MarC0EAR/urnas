<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $quiz->title }} - Consulta IEElige</title>

    <!-- Bootstrap CSS e Icons -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">
    
    <!-- CSS Global de Neo-Brutalismo -->
    <link rel="stylesheet" href="{{ asset('css/neo-brutalismo.css') }}">

    <!-- Scripts y Tailwind nativo de Laravel -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        .fade-in { animation: fadeIn 0.4s ease-in-out forwards; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body class="bg-[#fbfbfb] bg-pattern min-h-screen pb-32 font-sans antialiased selection:bg-[#C126B8] selection:text-white relative">

    <!-- ENCABEZADO TIPO NAVBAR (FIJO ARRIBA) -->
    <div class="sticky top-0 z-50 w-full bg-white border-b-4 border-[#C126B8] shadow-[0px_6px_0px_#C126B8] px-4 py-3 flex justify-between items-center transition-all">
        <div class="flex items-center gap-3 md:gap-4 truncate">
            <span class="bg-yellow-300 border-2 border-black px-2 py-1 text-xs font-black font-mono shadow-[2px_2px_0px_black] shrink-0">
                FOLIO: {{ $quiz->folio }}
            </span>
            <h2 class="font-montserrat font-black text-lg md:text-xl text-[var(--iee-purple)] uppercase tracking-wider mb-0 truncate">
                {{ $quiz->title }}
            </h2>
        </div>
        
        <button type="button" data-bs-toggle="modal" data-bs-target="#modalSalida" class="btn btn-danger border-3 border-black shadow-[3px_3px_0px_black] font-black uppercase text-xs shrink-0 transition-transform active:translate-y-1 active:shadow-none ms-3" title="Salir de la consulta">
            <i class="bi bi-shield-lock-fill md:me-1"></i> <span class="hidden md:inline">Salir</span>
        </button>
    </div>

    <!-- CONTENIDO PRINCIPAL -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
        
        <!-- ALERTA DE ÉXITO -->
        @if(session('success'))
            <div id="kiosk-success-alert" class="bg-green-400 border-4 border-black rounded-xl p-4 shadow-[6px_6px_0px_black] mb-8 flex justify-between items-center transition-opacity duration-500">
                <div class="font-montserrat font-black text-lg md:text-xl uppercase text-black">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                </div>
            </div>
            <script>
                setTimeout(() => {
                    const alert = document.getElementById('kiosk-success-alert');
                    if(alert) {
                        alert.style.opacity = '0';
                        setTimeout(() => alert.style.display = 'none', 500);
                    }
                }, 4000);
            </script>
        @endif

        <!-- ========================================== -->
        <!-- PANTALLA DE BIENVENIDA (ANUNCIO INICIAL) -->
        <!-- ========================================== -->
        <div id="welcome-screen" class="bg-white border-4 border-black rounded-xl p-8 md:p-12 shadow-[8px_8px_0px_black] text-center my-10 fade-in">
            
            <div class="mb-6">
                <i class="bi bi-ui-checks-grid text-6xl text-[#C126B8]"></i>
            </div>
            
            <h1 class="font-montserrat font-black text-3xl md:text-5xl text-[var(--iee-purple)] uppercase tracking-wider mb-6 leading-tight">
                {{ $quiz->title }}
            </h1>
            
            @if($quiz->description)
                <p class="font-calibri text-gray-700 font-bold text-xl md:text-2xl mb-8 border-t-4 border-b-4 border-black py-4 bg-gray-50">
                    {{ $quiz->description }}
                </p>
            @endif

            <div class="inline-block bg-yellow-300 border-3 border-black px-6 py-2 font-mono font-black text-lg shadow-[4px_4px_0px_black] mb-10">
                <i class="bi bi-calendar-event-fill me-2"></i> Fecha: {{ $quiz->created_at->format('d/m/Y') }}
            </div>
            
            <br>

            <button type="button" id="btn-start-quiz" class="bg-green-400 hover:bg-green-500 text-black border-4 border-black rounded-xl px-12 py-4 font-montserrat font-black text-2xl md:text-3xl uppercase tracking-wider shadow-[6px_6px_0px_black] transition-transform active:translate-y-1 active:shadow-none w-full md:w-auto">
                Continuar <i class="bi bi-arrow-right-circle-fill ms-2"></i>
            </button>
        </div>


        <!-- ========================================== -->
        <!-- CONTENEDOR DE LA ENCUESTA (Oculto al inicio)-->
        <!-- ========================================== -->
        <div id="quiz-container" class="hidden fade-in">
            <form id="quiz-form" action="{{ route('quizzes.guardar_respuestas', $quiz->id) }}" method="POST">
                @csrf

                @php 
                    $totalQuestions = count($quiz->questions); 
                    $qIndex = 0; 
                @endphp

                <!-- Preguntas -->
                @foreach($quiz->questions as $question)
                    @php
                        $qImgUrl = !empty($question->question_image)
                            ? asset(str_starts_with($question->question_image, 'img/') ? $question->question_image : 'storage/' . $question->question_image)
                            : null;
                    @endphp
                    <div class="question-step {{ $qIndex === 0 ? 'block' : 'hidden' }}" data-step="{{ $qIndex }}">
                        <div class="bg-white border-4 border-black rounded-xl p-6 shadow-[6px_6px_0px_black] mb-6 relative">
                            
                            <!-- Contador -->
                            <div class="absolute top-0 right-0 bg-black text-white px-3 py-1 font-mono font-bold text-sm rounded-bl-xl rounded-tr-lg border-l-4 border-b-4 border-black">
                                Pregunta {{ $qIndex + 1 }} de {{ $totalQuestions }}
                            </div>

                            <h3 class="font-montserrat font-black text-xl md:text-2xl text-gray-800 mb-4 mt-4">
                                <span class="text-[#C126B8]">{{ $qIndex + 1 }}.</span> {{ $question->question_text }}
                            </h3>

                            @if($qImgUrl)
                                <div class="mb-5 flex justify-center">
                                    <img src="{{ $qImgUrl }}" alt="Imagen de la pregunta" class="max-h-64 border-4 border-black rounded-lg shadow-[4px_4px_0px_black] object-contain bg-white p-1">
                                </div>
                            @endif

                            <!-- Opciones -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 options-group mt-6">
                                @foreach($question->options as $option)
                                    @php
                                        $optImgUrl = !empty($option->option_image)
                                            ? asset(str_starts_with($option->option_image, 'img/') ? $option->option_image : 'storage/' . $option->option_image)
                                            : null;
                                    @endphp
                                    <label class="flex items-start p-4 border-3 border-black rounded-xl cursor-pointer bg-gray-50 hover:bg-yellow-100 transition-colors shadow-[4px_4px_0px_black] h-full">
                                        
                                        <input type="radio" name="respuestas[{{ $question->id }}]" value="{{ $option->id }}" class="w-6 h-6 mt-1 shrink-0 text-[#C126B8] border-2 border-black focus:ring-[#C126B8] focus:ring-2 accent-[#C126B8]">
                                        
                                        <div class="ml-3 flex flex-col items-center justify-center gap-3 w-full">
                                            @if($optImgUrl)
                                                <img src="{{ $optImgUrl }}" alt="Opción" class="w-full max-h-48 object-contain border-2 border-black rounded-lg shadow-[2px_2px_0px_black] bg-white p-1">
                                            @endif
                                            
                                            @if($option->option_text)
                                                <span class="font-calibri font-black text-xl text-center text-gray-800">
                                                    {{ $option->option_text }}
                                                </span>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @php $qIndex++; @endphp
                @endforeach

                <!-- CONTROLES FIJOS -->
                <div class="fixed bottom-0 left-0 w-full bg-white border-t-4 border-[#C126B8] px-4 py-4 z-50 shadow-[0px_-6px_0px_rgba(0,0,0,0.1)]">
                    <div class="max-w-4xl mx-auto flex justify-between items-center">
                        
                        <button type="button" id="btn-prev" class="hidden bg-gray-200 hover:bg-gray-300 text-black border-4 border-black rounded-lg px-4 md:px-6 py-2 md:py-3 font-montserrat font-black uppercase shadow-[4px_4px_0px_black] active:translate-y-1 active:shadow-none">
                            <i class="bi bi-arrow-left md:me-2"></i> <span class="hidden md:inline">Anterior</span>
                        </button>
                        
                        <div id="error-msg" class="hidden font-montserrat font-black text-red-600 text-sm md:text-base mx-auto px-2 text-center animate-pulse">
                            <i class="bi bi-exclamation-triangle-fill"></i> <span class="hidden sm:inline">Selecciona una opción para avanzar</span><span class="sm:hidden">Elige una opción</span>
                        </div>

                        <button type="button" id="btn-next" class="bg-yellow-300 hover:bg-yellow-400 text-black border-4 border-black rounded-lg px-6 py-2 md:py-3 font-montserrat font-black text-lg md:text-xl uppercase shadow-[4px_4px_0px_black] active:translate-y-1 active:shadow-none ms-auto">
                            <span class="hidden md:inline">Siguiente</span> <i class="bi bi-arrow-right md:ms-2"></i>
                        </button>

                        <button type="submit" id="btn-submit" class="hidden bg-green-400 hover:bg-green-500 text-black border-4 border-black rounded-lg px-6 py-2 md:py-3 font-montserrat font-black text-lg md:text-xl uppercase tracking-wider shadow-[4px_4px_0px_black] active:translate-y-1 active:shadow-none ms-auto">
                            <i class="bi bi-send-check-fill me-2"></i> <span class="hidden md:inline">Finalizar</span><span class="md:hidden">Enviar</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

    </div>

    <!-- MODAL DE SALIDA SEGURA -->
    <div class="modal fade" id="modalSalida" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-4 border-black rounded-xl shadow-[8px_8px_0px_black]">
                <div class="modal-header bg-red-500 text-white border-b-4 border-black">
                    <h5 class="modal-title font-montserrat font-black uppercase text-xl">
                        <i class="bi bi-shield-lock-fill me-2"></i> Autorización Requerida
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="filter: invert(1);"></button>
                </div>
                <div class="modal-body p-6 bg-[#fbfbfb]">
                    <p class="font-calibri font-bold text-gray-700 mb-4 text-center">
                        Para salir del modo consulta, un supervisor (Admin o Sistemas) debe autorizar la acción.
                    </p>
                    
                    @if($errors->has('salida'))
                        <div class="bg-red-200 border-3 border-black rounded p-3 mb-4 text-center text-sm font-black uppercase text-red-800 shadow-[3px_3px_0px_black]">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first('salida') }}
                        </div>
                    @endif

                    <form action="{{ route('quizzes.salir_kiosco') }}" method="POST">
                        @csrf
                        <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">

                        <div class="mb-3">
                            <label class="font-montserrat font-black text-sm uppercase mb-1">Correo del Administrador</label>
                            <input type="email" name="email" required class="w-full font-calibri border-3 border-black rounded-lg p-2 shadow-[2px_2px_0px_black] focus:ring-0 text-lg">
                        </div>
                        <div class="mb-5">
                            <label class="font-montserrat font-black text-sm uppercase mb-1">Contraseña</label>
                            <input type="password" name="password" required class="w-full font-calibri border-3 border-black rounded-lg p-2 shadow-[2px_2px_0px_black] focus:ring-0 text-lg">
                        </div>
                        
                        <div class="flex gap-3">
                            <button type="button" data-bs-dismiss="modal" class="w-1/3 bg-gray-200 hover:bg-gray-300 text-black border-4 border-black rounded-xl p-2 font-montserrat font-black text-sm uppercase shadow-[4px_4px_0px_black] transition-transform active:translate-y-1 active:shadow-none">
                                Cancelar
                            </button>
                            <button type="submit" class="w-2/3 bg-red-400 hover:bg-red-500 text-black border-4 border-black rounded-xl p-2 font-montserrat font-black text-lg uppercase shadow-[4px_4px_0px_black] transition-transform active:translate-y-1 active:shadow-none">
                                Autorizar Salida
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- 1. IMPORTAR BOOTSTRAP -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    <!-- 2. SCRIPT DE INTERACCIÓN -->
    <!-- 2. SCRIPT DE INTERACCIÓN -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            // --- LOGICA DE LA PANTALLA DE BIENVENIDA ---
            const btnStartQuiz = document.getElementById('btn-start-quiz');
            const welcomeScreen = document.getElementById('welcome-screen');
            const quizContainer = document.getElementById('quiz-container');
            const successAlert = document.getElementById('kiosk-success-alert');

            if (btnStartQuiz) {
                btnStartQuiz.addEventListener('click', function() {
                    welcomeScreen.classList.add('hidden');
                    quizContainer.classList.remove('hidden');
                    
                    if(successAlert) {
                        successAlert.style.display = 'none';
                    }
                });
            }

            // --- LOGICA DE PAGINACIÓN DE PREGUNTAS ---
            const steps = document.querySelectorAll('.question-step');
            const totalSteps = steps.length;
            let currentStep = 0;

            const btnPrev = document.getElementById('btn-prev');
            const btnNext = document.getElementById('btn-next');
            const btnSubmit = document.getElementById('btn-submit');
            const errorMsg = document.getElementById('error-msg');

            function updateUI() {
                steps.forEach((step, index) => {
                    if (index === currentStep) {
                        step.classList.remove('hidden');
                        step.classList.add('block');
                    } else {
                        step.classList.add('hidden');
                        step.classList.remove('block');
                    }
                });

                // Botón Anterior: Ocultar si estamos en la primera pregunta
                if (btnPrev) {
                    btnPrev.classList.toggle('hidden', currentStep === 0);
                }
                
                // Control estricto para Siguiente y Finalizar
                if (currentStep >= totalSteps - 1) {
                    // Si es la última pregunta (o solo hay 1)
                    if (btnNext) btnNext.classList.add('hidden');
                    if (btnSubmit) btnSubmit.classList.remove('hidden');
                } else {
                    // Si hay más preguntas adelante
                    if (btnNext) btnNext.classList.remove('hidden');
                    if (btnSubmit) btnSubmit.classList.add('hidden');
                }

                if (errorMsg) errorMsg.classList.add('hidden');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            // Inicializar estado de botones al cargar por si solo hay 1 pregunta
            updateUI();

            if (btnNext) {
                btnNext.addEventListener('click', function() {
                    const currentQuestion = steps[currentStep];
                    const isChecked = currentQuestion.querySelector('input[type="radio"]:checked');

                    if (!isChecked) {
                        if (errorMsg) errorMsg.classList.remove('hidden');
                        return; 
                    }

                    if (currentStep < totalSteps - 1) {
                        currentStep++;
                        updateUI();
                    }
                });
            }

            if (btnPrev) {
                btnPrev.addEventListener('click', function() {
                    if (currentStep > 0) {
                        currentStep--;
                        updateUI();
                    }
                });
            }
            
            const quizForm = document.getElementById('quiz-form');
            if (quizForm) {
                quizForm.addEventListener('submit', function(e) {
                    const currentQuestion = steps[currentStep];
                    const isChecked = currentQuestion.querySelector('input[type="radio"]:checked');
                    
                    if (!isChecked) {
                        e.preventDefault(); 
                        if (errorMsg) errorMsg.classList.remove('hidden');
                    }
                });
            }

            @if($errors->has('salida'))
                const modalSalidaObj = new bootstrap.Modal(document.getElementById('modalSalida'));
                modalSalidaObj.show();
            @endif
        });
    </script>
</body>
</html>