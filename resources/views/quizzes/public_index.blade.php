<x-app-layout>
    <div class="min-h-screen bg-[#fbfbfb] bg-pattern pb-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pt-8">
            
            <!-- Encabezado y Buscador Manual -->
            <div class="bg-white border-4 border-[#C126B8] rounded-xl p-6 shadow-[6px_6px_0px_#C126B8] flex flex-col md:flex-row items-center justify-between mb-8 gap-4">
                <div>
                    <h2 class="font-montserrat font-black text-2xl text-[#C126B8] uppercase tracking-wider mb-0">
                        <i class="bi bi-ui-checks-grid me-2"></i> Consultas Disponibles
                    </h2>
                    <p class="font-calibri text-gray-600 font-semibold mt-1 mb-0">
                        Selecciona una encuesta de la lista o ingresa un código privado.
                    </p>
                </div>
                
                <!-- Botón que abre el modal vacío -->
                <button type="button" onclick="abrirModalConsulta()" class="btn btn-warning border-3 border-black shadow-[4px_4px_0px_black] font-black uppercase text-lg px-6 py-3 transition-transform active:translate-y-1 active:shadow-none">
                    <i class="bi bi-upc-scan me-2"></i> Iniciar con Folio / Código
                </button>
            </div>

            <!-- Mensajes de Error o Éxito -->
            @if(session('success'))
                <div class="bg-green-200 border-4 border-black rounded-xl p-4 shadow-[4px_4px_0px_black] mb-6 font-montserrat font-black text-sm uppercase">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                </div>
            @endif

            @if($errors->has('folio'))
                <div class="bg-red-200 border-4 border-black rounded-xl p-4 shadow-[4px_4px_0px_black] mb-6 font-montserrat font-black text-sm uppercase text-red-800">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first('folio') }}
                </div>
            @endif

            <!-- Tabla de Consultas -->
            <div class="bg-white border-4 border-black rounded-xl overflow-hidden shadow-[6px_6px_0px_black]">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-gray-800 text-white border-b-4 border-black font-montserrat uppercase">
                            <tr>
                                <th class="py-4 px-4 text-center">Folio</th>
                                <th class="py-4 px-4">Título</th>
                                <th class="py-4 px-4">Descripción</th>
                                <th class="py-4 px-4 text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="font-calibri font-semibold text-lg align-middle">
                            @forelse($quizzes as $quiz)
                                <tr class="border-b-2 border-gray-200">
                                    <td class="px-4 py-3 text-center">
                                        <span class="bg-gray-200 border-2 border-black px-2 py-1 rounded font-mono font-black shadow-[2px_2px_0px_black]">
                                            {{ $quiz->folio }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-[var(--iee-purple)] font-black">{{ $quiz->title }}</td>
                                    <td class="px-4 py-3 text-gray-600 text-base">{{ Str::limit($quiz->description, 60) ?: 'Sin descripción' }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <!-- Botón que abre el modal y le pasa el folio -->
                                        <button type="button" onclick="abrirModalConsulta('{{ $quiz->folio }}')" class="bg-blue-300 hover:bg-blue-400 text-black border-2 border-black px-4 py-2 font-black text-sm uppercase shadow-[3px_3px_0px_black] transition-transform active:translate-y-1 active:shadow-none">
                                            <i class="bi bi-play-circle-fill me-1"></i> Iniciar Encuesta
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-10 text-gray-500 font-bold">
                                        <i class="bi bi-inbox text-5xl block mb-3"></i>
                                        No hay consultas activas en este momento.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- MODAL FLOTANTE PARA INGRESAR EL CÓDIGO -->
    <div class="modal fade" id="modalAccesoConsulta" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-4 border-black rounded-xl shadow-[8px_8px_0px_black]">
                <div class="modal-header bg-[var(--iee-purple)] text-white border-b-4 border-black">
                    <h5 class="modal-title font-montserrat font-black uppercase text-xl">
                        <i class="bi bi-upc-scan me-2"></i> Acceso a Consulta
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="filter: invert(1);"></button>
                </div>
                <div class="modal-body p-6 text-center bg-pattern">
                    
                    <p class="font-calibri font-bold text-lg mb-4 bg-white p-3 border-2 border-black rounded shadow-[2px_2px_0px_black]">
                        Verifica el código de la consulta y presiona continuar.
                    </p>

                    <form method="POST" action="{{ route('quizzes.acceso') }}">
                        @csrf
                        <div class="mb-4">
                            <input id="inputFolioModal" class="form-control text-center font-mono font-black text-4xl border-4 border-black rounded-xl p-4 shadow-[4px_4px_0px_black] focus:ring-0 focus:border-[var(--iee-purple)] uppercase" type="text" name="folio" required autocomplete="off" placeholder="CÓDIGO">
                        </div>

                        <button type="submit" class="w-full bg-green-400 hover:bg-green-500 text-black border-4 border-black rounded-xl p-3 font-montserrat font-black text-2xl uppercase shadow-[4px_4px_0px_black] transition-transform active:translate-y-1 active:shadow-none mt-2">
                            Ingresar <i class="bi bi-arrow-right-circle-fill ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script para inyectar el código y abrir el modal -->
    <script>
        let modalInstancia = null;

        function abrirModalConsulta(folio = '') {
            // Instanciar el modal si no existe
            if (!modalInstancia) {
                modalInstancia = new bootstrap.Modal(document.getElementById('modalAccesoConsulta'));
            }

            // Inyectar el folio en el input
            const inputFolio = document.getElementById('inputFolioModal');
            inputFolio.value = folio;

            // Abrir modal
            modalInstancia.show();

            // Poner el foco en el input automáticamente
            setTimeout(() => {
                inputFolio.focus();
            }, 500);
        }
    </script>
</x-app-layout>