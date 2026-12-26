<x-guest-layout>
    <!-- Contenedor Principal (Alpine.js inicializado con modalCierreAbierto) -->
    <div x-data="{ modalAbierto: false, planillaActiva: null, modalCierreAbierto: false }" class="min-h-screen bg-[var(--bg-light)] p-4 sm:p-8 flex flex-col items-center">
        
        <!-- PANTALLA DE ÉXITO (Bloquea la urna por 5 segundos exactos) -->
        @if(session('voto_registrado'))
            <div x-data="{ mostrar: true }" x-show="mostrar" x-init="setTimeout(() => mostrar = false, 1000)" 
                 class="fixed inset-0 z-[100] flex flex-col items-center justify-center bg-green-500 transition-opacity duration-500">
                <i class="bi bi-check-circle-fill text-white text-9xl mb-4 shadow-black drop-shadow-xl"></i>
                <h1 class="font-montserrat font-black text-5xl md:text-7xl text-white uppercase tracking-widest drop-shadow-lg text-center mb-4">
                    ¡VOTO REGISTRADO!
                </h1>
                <p class="font-calibri font-bold text-white text-2xl animate-pulse">
                    Preparando la urna para el siguiente votante...
                </p>
            </div>
        @endif

        <!-- MENSAJE DE ERROR SI FALLA EL LOGIN DE CIERRE -->
        @error('auth_cierre')
            <div x-data="{ errorShow: true }" x-show="errorShow" class="fixed top-4 left-1/2 transform -translate-x-1/2 z-[150] bg-red-600 text-white font-bold px-6 py-3 rounded-xl border-4 border-[var(--iee-black)] shadow-[6px_6px_0px_var(--iee-black)] flex items-center gap-3">
                <i class="bi bi-exclamation-triangle-fill text-2xl"></i>
                <span>{{ $message }}</span>
                <button @click="errorShow = false"><i class="bi bi-x-lg"></i></button>
            </div>
        @enderror

        <!-- ENCABEZADO DE LA URNA -->
        <div class="w-full max-w-6xl bg-white border-4 border-[var(--iee-black)] rounded-2xl p-6 mb-8 shadow-[8px_8px_0px_var(--iee-purple)] flex flex-col md:flex-row justify-between items-center text-center md:text-left gap-4">
            <div>
                <h1 class="font-montserrat font-black text-3xl text-[var(--iee-purple)] uppercase tracking-wider">Boleta Electoral</h1>
                <p class="font-calibri font-bold text-gray-600 text-lg">Folio: {{ $urna->folio }}</p>
            </div>
            <div class="bg-[var(--iee-gold-light)] border-4 border-[var(--iee-gold)] px-6 py-3 rounded-xl">
                <span class="font-black text-[var(--iee-black)] uppercase tracking-widest text-lg">Seleccione una Planilla</span>
            </div>
        </div>

        <!-- CUADRÍCULA DE PLANILLAS (Centrado Dinámico con Flexbox) -->
        <div class="w-full max-w-6xl mx-auto flex flex-wrap justify-center gap-8">
            @foreach($planillas as $planilla)
                <!-- Tarjeta de Planilla -->
                <button @click="planillaActiva = {{ $planilla->id }}; modalAbierto = true" 
                        class="w-full max-w-[320px] bg-white border-4 border-[var(--iee-black)] rounded-2xl p-8 flex flex-col items-center justify-center gap-6 shadow-[12px_12px_0px_var(--iee-black)] hover:-translate-y-2 hover:shadow-[16px_16px_0px_var(--iee-gold)] transition-all cursor-pointer group">
                    
                    <div class="w-40 h-40 rounded-full border-4 border-[var(--iee-black)] overflow-hidden bg-gray-100 group-hover:scale-105 transition-transform shrink-0">
                        @if(!empty($planilla->photo))
                            <img src="{{ asset($planilla->photo) }}" class="w-full h-full object-cover">
                        @else
                            <img src="{{ asset('img/planillas/circulo.png') }}" class="w-full h-full object-cover p-2">
                        @endif
                    </div>
                    
                    <h2 class="font-montserrat font-black text-2xl text-[var(--iee-purple)] uppercase text-center w-full break-words">
                        {{ $planilla->name }}
                    </h2>
                </button>
            @endforeach
        </div>

        <!-- MODALES DE CONFIRMACIÓN DE VOTO (Uno por cada planilla) -->
        <div x-show="modalAbierto" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-black/80 backdrop-blur-sm">
            @foreach($planillas as $planilla)
                @php
                    $tieneCandidatos = isset($planilla->candidatos) && count($planilla->candidatos) > 0;
                @endphp

                <div x-show="planillaActiva === {{ $planilla->id }}" @click.away="modalAbierto = false" 
                     class="bg-white border-4 border-[var(--iee-black)] rounded-2xl w-full {{ $tieneCandidatos ? 'max-w-5xl' : 'max-w-2xl' }} max-h-[95vh] flex flex-col shadow-[16px_16px_0px_var(--iee-gold)] overflow-hidden">
                    
                    <!-- Cabecera del Modal -->
                    <div class="bg-[var(--iee-black)] text-white p-4 sm:p-6 flex justify-between items-center border-b-4 border-[var(--iee-gold)]">
                        <h2 class="font-montserrat font-black text-xl sm:text-2xl uppercase tracking-widest">Confirma tu selección</h2>
                        <button @click="modalAbierto = false" class="text-white hover:text-red-500 transition-colors">
                            <i class="bi bi-x-circle-fill text-3xl"></i>
                        </button>
                    </div>

                    @if($tieneCandidatos)
                        <!-- CUERPO DIVIDIDO CUANDO SÍ HAY CANDIDATOS -->
                        <div class="flex flex-col md:flex-row flex-grow overflow-hidden bg-[var(--bg-light)]">
                            
                            <!-- COLUMNA IZQUIERDA: Logo y Nombre del Partido -->
                            <div class="w-full md:w-2/5 p-6 sm:p-10 flex flex-col items-center justify-center bg-white border-b-4 md:border-b-0 md:border-r-4 border-[var(--iee-black)] shrink-0">
                                <div class="w-40 h-40 sm:w-56 sm:h-56 rounded-full border-4 border-[var(--iee-black)] overflow-hidden bg-gray-100 shadow-[8px_8px_0px_var(--iee-gold)] mb-6 shrink-0">
                                    @if(!empty($planilla->photo))
                                        <img src="{{ asset($planilla->photo) }}" class="w-full h-full object-cover">
                                    @else
                                        <img src="{{ asset('img/planillas/circulo.png') }}" class="w-full h-full object-cover p-2">
                                    @endif
                                </div>
                                <h2 class="font-montserrat font-black text-3xl sm:text-4xl text-[var(--iee-purple)] uppercase text-center w-full break-words">
                                    {{ $planilla->name }}
                                </h2>
                            </div>

                            <!-- COLUMNA DERECHA: Integrantes (Scrollable) -->
                            <div class="w-full md:w-3/5 p-4 sm:p-6 overflow-y-auto max-h-[40vh] md:max-h-[60vh] flex flex-col gap-4">
                                <h3 class="font-montserrat font-black text-lg text-gray-700 uppercase border-b-4 border-gray-200 pb-2 mb-2">Integrantes de la Planilla</h3>
                                
                                @foreach($planilla->candidatos as $candidato)
                                    <div class="bg-white border-4 border-[var(--iee-black)] rounded-xl p-3 sm:p-4 flex items-center gap-4 shadow-[4px_4px_0px_var(--iee-purple)] hover:-translate-y-1 transition-transform">
                                        <!-- Foto del Candidato -->
                                        <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full border-4 border-[var(--iee-black)] overflow-hidden bg-gray-200 shrink-0">
                                            @if(!empty($candidato->photo))
                                                <img src="{{ asset('img/candidatos/uploads/' . basename($candidato->photo)) }}" onerror="this.src='{{ asset($candidato->photo) }}'" class="w-full h-full object-cover">
                                            @else
                                                @if(in_array(strtolower(trim($candidato->gender)), ['mujer', 'femenino', 'f', 'm']))
                                                    <img src="{{ asset('img/candidatos/default_mujer.png') }}" class="w-full h-full object-cover bg-[var(--iee-gold-light)] p-1">
                                                @else
                                                    <img src="{{ asset('img/candidatos/default_hombre.png') }}" class="w-full h-full object-cover bg-gray-100 p-1">
                                                @endif
                                            @endif
                                        </div>
                                        <!-- Datos del Candidato -->
                                        <div>
                                            <span class="block font-montserrat font-black text-[10px] sm:text-xs text-[var(--iee-purple)] uppercase tracking-widest mb-1">{{ $candidato->position }}</span>
                                            <span class="font-calibri font-bold text-base sm:text-lg text-[var(--iee-black)] leading-tight">{{ $candidato->name }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                        </div>
                    @else
                        <!-- CUERPO CENTRADO Y GRANDE CUANDO NO HAY CANDIDATOS -->
                        <div class="w-full p-8 sm:p-10 flex flex-col items-center justify-center bg-white text-center">
                            <div class="w-52 h-52 sm:w-64 sm:h-64 rounded-full border-4 border-[var(--iee-black)] overflow-hidden bg-gray-100 shadow-[10px_10px_0px_var(--iee-gold)] mb-6 shrink-0">
                                @if(!empty($planilla->photo))
                                    <img src="{{ asset($planilla->photo) }}" class="w-full h-full object-cover">
                                @else
                                    <img src="{{ asset('img/planillas/circulo.png') }}" class="w-full h-full object-cover p-3">
                                @endif
                            </div>
                            <h2 class="font-montserrat font-black text-3xl sm:text-4xl text-[var(--iee-purple)] uppercase text-center w-full break-words mb-3">
                                {{ $planilla->name }}
                            </h2>
                            <p class="font-calibri font-bold text-sm text-gray-400">
                                No hay candidatos registrados en esta planilla.
                            </p>
                        </div>
                    @endif

                    <!-- Botón de Confirmar Voto -->
                    <div class="p-4 sm:p-6 bg-white border-t-4 border-[var(--iee-black)] flex justify-center shrink-0">
                        <form action="{{ route('votaciones.votar', $urna->id) }}" method="POST"
                              x-data="{ procesando: false }"
                              @submit.prevent="if (!procesando) { procesando = true; window.emitirPitido(); setTimeout(() => $el.submit(), 900); }"
                              class="w-full m-0 form-votar">
                            @csrf
                            <input type="hidden" name="planilla_id" value="{{ $planilla->id }}">
                            <button type="submit" :disabled="procesando"
                                    :class="procesando ? 'bg-gray-500 translate-y-2 shadow-none cursor-not-allowed' : 'bg-[var(--iee-purple)] hover:bg-[var(--iee-purple-hover)] hover:-translate-y-1 active:translate-y-2 active:shadow-none shadow-[8px_8px_0px_var(--iee-black)] cursor-pointer'"
                                    class="w-full py-4 sm:py-6 border-4 border-[var(--iee-black)] text-white font-montserrat font-black text-2xl sm:text-4xl uppercase tracking-widest rounded-xl transition-all">
                                <span x-show="!procesando">VOTAR POR ESTA PLANILLA</span>
                                <span x-show="procesando" style="display: none;">REGISTRANDO...</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- FOOTER Y BOTÓN SECRETO PARA CERRAR URNA -->
        <div class="mt-auto pt-12 pb-4 flex items-center justify-center gap-2 text-center font-calibri font-bold text-gray-400 text-sm tracking-wide">
            <span>INSTITUTO ESTATAL ELECTORAL DE AGUASCALIENTES</span>
            <button @click="modalCierreAbierto = true" class="text-gray-300 hover:text-red-500 transition-colors focus:outline-none" title="Acceso Administrativo">
                <i class="bi bi-lock-fill"></i>
            </button>
        </div>

        <!-- MODAL ADMINISTRATIVO DE CIERRE DE URNA -->
        <div x-show="modalCierreAbierto" style="display: none;" class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-black/90 backdrop-blur-sm">
            <div @click.away="modalCierreAbierto = false" class="bg-white border-4 border-[var(--iee-black)] rounded-2xl w-full max-w-md p-8 shadow-[12px_12px_0px_var(--iee-black)]">
                
                <div class="text-center mb-6 border-b-4 border-gray-100 pb-4">
                    <i class="bi bi-exclamation-octagon-fill text-5xl text-red-600 mb-2"></i>
                    <h2 class="font-montserrat font-black text-2xl uppercase">Terminar Elección</h2>
                    <p class="text-sm font-bold text-gray-500 mt-2">Ingrese las credenciales del Administrador para cerrar esta casilla y generar resultados.</p>
                </div>

                <form action="{{ route('votaciones.cerrar', $urna->id) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block font-bold text-[var(--iee-black)] text-sm mb-1 uppercase">Correo Electrónico</label>
                        <input type="email" name="email" required placeholder="admin@ieeags.mx" 
                               class="w-full border-4 border-[var(--iee-black)] rounded-lg p-3 font-bold focus:border-[var(--iee-purple)] focus:ring-0 outline-none">
                    </div>

                    <div class="mb-6" x-data="{ showPassword: false }">
                        <label class="block font-bold text-[var(--iee-black)] text-sm mb-1 uppercase">Contraseña</label>
                        <div class="relative">
                            <input :type="showPassword ? 'text' : 'password'" name="password" required placeholder="••••••••" 
                                   class="w-full border-4 border-[var(--iee-black)] rounded-lg p-3 pr-12 font-bold focus:border-[var(--iee-purple)] focus:ring-0 outline-none">
                            <button type="button" @click="showPassword = !showPassword" 
                                    class="absolute inset-y-0 right-0 px-4 flex items-center text-gray-500 hover:text-[var(--iee-purple)] focus:outline-none">
                                <i :class="showPassword ? 'bi-eye-slash-fill' : 'bi-eye-fill'" class="bi text-xl"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="flex gap-3">
                        <button type="button" @click="modalCierreAbierto = false" class="w-1/3 py-3 bg-gray-200 border-4 border-[var(--iee-black)] font-black uppercase rounded-lg hover:bg-gray-300">
                            Cancelar
                        </button>
                        <button type="submit" class="w-2/3 py-3 bg-red-600 text-white border-4 border-[var(--iee-black)] font-black uppercase rounded-lg shadow-[4px_4px_0px_var(--iee-black)] hover:bg-red-700 hover:-translate-y-1 transition-all">
                            Cerrar Urna
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- SCRIPT UNIFICADO GLOBAL (Incluye pitido e impresión de ticket) -->
    <script src="{{ asset('js/app-custom.js') }}"></script>
</x-guest-layout>