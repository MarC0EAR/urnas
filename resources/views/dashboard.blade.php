<x-app-layout>
    <!-- 1. Envolvemos el contenedor principal con Alpine.js -->
    <div x-data="{ sidebarOpen: {{ session('success') || $errors->any() ? 'true' : 'false' }} }" class="min-h-screen bg-[#fbfbfb] bg-pattern pb-12">
        
        <!-- Cabecera / Banner -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pt-8 pb-4">
            <div class="bg-white border-4 border-[#C126B8] rounded-xl p-6 shadow-[6px_6px_0px_#C126B8] flex flex-col md:flex-row items-center justify-between">
                <div>
                    <h2 class="font-montserrat font-black text-2xl text-[#C126B8] uppercase tracking-wider mb-0">
                        <i class="bi bi-cpu-fill me-2"></i> Panel Admin
                    </h2>
                    <p class="font-calibri text-gray-600 font-semibold mt-1 mb-0">
                        Centro de Control y Administración General
                    </p>
                </div>
                
                <!-- Botón para abrir el panel de dispositivos -->
                <button @click="sidebarOpen = true" type="button" class="btn btn-warning border-2 border-black shadow-[3px_3px_0px_black] font-bold uppercase mt-4 md:mt-0">
                    <i class="bi bi-router me-1"></i> Ver Dispositivos
                </button>
            </div>
        </div>

        <!-- Cuadrícula de Botones -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                <!-- Botón 1: Usuarios -->
                <a href="{{ route('usuarios.index') }}" class="neo-card card-guinda">
                    <div class="w-full flex items-center justify-between">
                        <h3 class="font-montserrat font-black text-2xl uppercase tracking-wider mb-0">Usuarios</h3>
                        <i class="bi bi-people-fill neo-icon"></i>
                    </div>
                    <p class="w-full text-left font-calibri font-bold text-lg opacity-90 mt-2 mb-0">
                        Gestión de administradores, operadores y listado electoral del sistema.
                    </p>
                </a>
                
                <!-- Botón 2: Instituciones -->
                <a href="{{ route('instituciones.index') }}" class="neo-card card-guinda">
                    <div class="w-full flex items-center justify-between">
                        <h3 class="font-montserrat font-black text-2xl uppercase tracking-wider mb-0">Instituciones</h3>
                        <i class="bi bi-bank2 neo-icon"></i>
                    </div>
                    <p class="w-full text-left font-calibri font-bold text-lg opacity-90 mt-2 mb-0">
                        Administra escuelas, universidades y organismos que usan las urnas.
                    </p>
                </a>

                <!-- Botón 3: Elecciones -->
                <a href="{{ route('elecciones.index') }}" class="neo-card card-grafito">
                    <div class="w-full flex items-center justify-between">
                        <h3 class="font-montserrat font-black text-2xl uppercase tracking-wider mb-0">Elecciones</h3>
                        <i class="bi bi-box-seam-fill neo-icon"></i>
                    </div>
                    <p class="w-full text-left font-calibri font-bold text-lg opacity-90 mt-2 mb-0">
                        Configuración de planillas, candidatos y apertura de casillas virtuales.
                    </p>
                </a>

                <!-- Botón 4: Consultas -->
                <a href="{{ route('quizzes.index') }}" class="neo-card card-grafito">
                    <div class="w-full flex items-center justify-between">
                        <h3 class="font-montserrat font-black text-2xl uppercase tracking-wider mb-0">Consultas</h3>
                        <i class="bi bi-clipboard-data-fill neo-icon"></i>
                    </div>
                    <p class="w-full text-left font-calibri font-bold text-lg opacity-90 mt-2 mb-0">
                        Configuración de encuestas, preguntas y respuestas virtuales.
                    </p>
                </a>
                
                @if(Auth::user()->fk_user_type == 2)
                    <!-- Botón 5: Bitácora (Alargado) -->
                    <a href="{{ route('bitacora.index') }}" class="neo-card card-guinda md:col-span-2">
                        <div class="w-full flex items-center justify-between">
                            <h3 class="font-montserrat font-black text-2xl uppercase tracking-wider mb-0">Bitácora</h3>
                            <i class="bi bi-journal-text neo-icon"></i>
                        </div>
                        <p class="w-full text-left font-calibri font-bold text-lg opacity-90 mt-2 mb-0">
                            Registro de actividades, movimientos y eventos del sistema.
                        </p>
                    </a>
                @endif
            </div>
        </div>
        
        <!-- 2. Panel Lateral Neo-brutalista (Offcanvas) -->
        <div x-show="sidebarOpen" class="fixed inset-0 z-50 overflow-hidden" style="display: none;" x-cloak>
            <!-- Fondo oscuro semitransparente -->
            <div x-show="sidebarOpen" x-transition.opacity class="absolute inset-0 bg-black bg-opacity-40" @click="sidebarOpen = false"></div>
            
            <!-- Contenedor del panel deslizable -->
            <div x-show="sidebarOpen" 
                 x-transition:enter="transform transition ease-in-out duration-300" 
                 x-transition:enter-start="translate-x-full" 
                 x-transition:enter-end="translate-x-0" 
                 x-transition:leave="transform transition ease-in-out duration-300" 
                 x-transition:leave-start="translate-x-0" 
                 x-transition:leave-end="translate-x-full" 
                 class="fixed inset-y-0 right-0 max-w-sm w-full bg-[#fbfbfb] border-l-4 border-black shadow-[-8px_0px_0px_black] flex flex-col">
                 
                 <!-- Cabecera del Panel -->
                 <div class="px-6 py-4 border-b-4 border-black bg-[#C126B8] text-white flex justify-between items-center">
                    <h2 class="font-black uppercase text-xl mb-0"><i class="bi bi-router"></i> Red Activa</h2>
                    <button @click="sidebarOpen = false" class="text-white hover:text-gray-200 transition-colors">
                        <i class="bi bi-x-circle-fill text-3xl"></i>
                    </button>
                 </div>
                 
                 <!-- Lista de Dispositivos Conectados -->
                 <div id="contenedor-dispositivos" class="p-4 overflow-y-auto flex-1 bg-pattern">
                    
                    @if(session('success'))
                        <div class="bg-green-300 border-2 border-black p-2 mb-3 font-bold text-xs shadow-[2px_2px_0px_black] flex justify-between">
                            <span><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</span>
                            <button onclick="this.parentElement.style.display='none'"><i class="bi bi-x"></i></button>
                        </div>
                    @endif

                    @if(isset($dispositivos) && count($dispositivos) > 0)
                        @foreach($dispositivos as $disp)
                            @php
                                // Calculamos si la última actividad fue hace menos de 15 min (900 segundos)
                                $isOnline = (\Carbon\Carbon::now()->timestamp - $disp->last_activity) <= 900;
                            @endphp

                            <div class="bg-white border-2 border-black rounded-lg p-3 mb-4 shadow-[4px_4px_0px_black] {{ $isOnline ? 'border-l-8 border-l-green-500' : 'border-l-8 border-l-gray-400 opacity-80' }}">
                                
                                <div class="flex justify-between items-center border-b-2 border-black pb-1 mb-2">
                                    <div class="font-black text-lg text-gray-800">
                                        <i class="bi bi-person-badge-fill text-[#C126B8]"></i> {{ $disp->name }}
                                    </div>
                                    
                                    <!-- Insignia de Estado de Inactividad -->
                                    @if($isOnline)
                                        <span class="badge bg-success border border-black text-xs shadow-[2px_2px_0px_black] animate-pulse">Activo</span>
                                    @else
                                        <span class="badge bg-secondary border border-black text-xs shadow-[2px_2px_0px_black]">Ausente</span>
                                    @endif
                                </div>

                                <!-- Identificador Real y de Red -->
                                <div class="text-sm font-semibold mb-1">
                                    <b>ID Sesión:</b> <span class="bg-gray-200 px-1 border border-black font-mono text-xs">{{ substr($disp->session_id, 0, 5) }}...</span>
                                </div>
                                <div class="text-sm font-semibold">
                                    <b>IP:</b> <span class="bg-gray-200 px-1 border border-black">{{ $disp->ip_address }}</span>
                                </div>
                                
                                <div class="text-xs text-gray-600 mt-2 bg-gray-100 p-1 border border-gray-300 rounded" title="{{ $disp->user_agent }}">
                                    {{ \Illuminate\Support\Str::limit($disp->user_agent, 60) }}
                                </div>
                                
                                <div class="text-xs font-black text-[#C126B8] mt-3">
                                    <i class="bi bi-stopwatch-fill"></i> Tiempo total: 
                                    {{ $disp->login_time ? \Carbon\Carbon::parse($disp->login_time)->diffForHumans(null, true) : 'Desconocido' }}
                                </div>
                                
                                <!-- SECCIÓN DE ASIGNACIÓN DE CASILLA ESTANDARIZADA -->
                                <div class="mt-3 pt-3 border-t-2 border-black border-dashed">
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="font-bold text-xs uppercase">Casilla:</span>
                                        @if($disp->assigned_urn)
                                            <span class="bg-green-300 border border-black font-mono text-black font-bold px-2 py-0.5 text-xs shadow-[2px_2px_0px_black]">
                                                CASILLA #{{ $disp->assigned_urn->booth_number }} ({{ $disp->assigned_urn->folio }})
                                            </span>
                                        @else
                                            <span class="bg-yellow-300 border border-black text-black font-bold px-2 py-0.5 text-xs shadow-[2px_2px_0px_black]">
                                                Sin Asignar
                                            </span>
                                        @endif
                                    </div>

                                    <form action="{{ route('sesiones.asignar_urna') }}" method="POST" class="flex flex-col gap-2 mt-2">
                                        @csrf
                                        <input type="hidden" name="session_id" value="{{ $disp->session_id }}">
                                        
                                        <div class="flex gap-2">
                                            <!-- Input para el Número de Casilla -->
                                            <input type="number" name="booth_number" min="1" required placeholder="N°" title="Número de Casilla" class="w-16 font-calibri font-bold text-center border-2 border-black rounded focus:ring-0 shadow-[2px_2px_0px_black]" {{ $disp->assigned_urn ? 'value='.$disp->assigned_urn->booth_number : '' }}>
                                            
                                            <!-- Selector de Urna (Folio) -->
<select name="fk_urn" required class="w-full font-calibri text-sm border-2 border-black rounded p-1 focus:ring-0 shadow-[2px_2px_0px_black] bg-white font-bold">
    <option value="" disabled {{ !$disp->assigned_urn ? 'selected' : '' }}>Elegir Urna...</option>
    
    @foreach($urnasDisponibles as $urna)
        @php
            $colorFondo = $urna->active == 2 ? '#dcfce7' : '#fee2e2'; 
            $colorTexto = $urna->active == 2 ? '#166534' : '#991b1b';
            $indicador  = $urna->active == 2 ? '🟢' : '🔴';
        @endphp
        
        <option value="{{ $urna->id }}" 
                style="background-color: {{ $colorFondo }}; color: {{ $colorTexto }}; font-weight: bold;"
                {{ $disp->assigned_urn && $disp->assigned_urn->id == $urna->id ? 'selected' : '' }}>
            {{ $indicador }} {{ $urna->folio }} - {{ Str::limit($urna->institucion, 12) }}
        </option>
    @endforeach
</select>

                                            <button type="submit" class="bg-[var(--iee-purple)] hover:bg-[#a01f99] text-white border-2 border-black px-3 py-1 font-bold text-xs uppercase shadow-[2px_2px_0px_black] transition-transform active:translate-y-0.5 active:shadow-none shrink-0" title="Vincular Casilla">
                                                Ligar
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                <!-- FIN SECCIÓN ASIGNACIÓN -->

                            </div>
                        @endforeach
                    @else
                        <div class="text-center font-bold text-gray-500 mt-10">
                            <i class="bi bi-pc text-4xl block mb-2"></i>
                            No hay dispositivos conectados.
                        </div>
                    @endif
                 </div>
            </div>
        </div>

    </div>

    <script src="{{ asset('js/app-custom.js') }}"></script>
</x-app-layout>