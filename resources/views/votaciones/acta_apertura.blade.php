<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center p-4 sm:p-8 font-calibri bg-gray-50">
        
        <!-- Tarjeta Blanca Principal -->
        <div class="bg-white border-4 border-[var(--iee-black)] p-8 sm:p-12 max-w-4xl w-full relative shadow-[16px_16px_0px_var(--iee-black)]">
            
            <div class="flex justify-between items-center border-b-4 border-[var(--iee-black)] pb-6 mb-8">
                <img src="{{ asset('img/logo-iee.png') }}" alt="IEE" class="h-16 w-auto object-contain">
                <img src="{{ asset('img/logo-ieelige.png') }}" alt="IEElige" class="h-16 w-auto object-contain">
                
                @php
                    $escudoArchivo = isset($urna->imgInstitucion) ? basename($urna->imgInstitucion) : (isset($urna->shield) ? basename($urna->shield) : 'default.png');
                    $mostrarEscudo = !empty($escudoArchivo) && $escudoArchivo !== 'default.png' && file_exists(public_path('logos/' . $escudoArchivo));
                @endphp

                @if($mostrarEscudo)
                    <img src="{{ asset('logos/' . $escudoArchivo) }}" alt="Institución" class="h-16 w-auto object-contain border-2 border-[var(--iee-black)] rounded-md p-1 bg-white">
                @else
                    <div class="h-16 w-16 bg-[var(--iee-gold-light)] border-2 border-[var(--iee-black)] flex items-center justify-center rounded-lg shadow-[2px_2px_0px_var(--iee-black)]">
                        <i class="bi bi-bank text-3xl text-[var(--iee-black)]"></i>
                    </div>
                @endif
            </div>

            <div class="text-center mb-10">
                <h1 class="font-montserrat font-black text-3xl text-[var(--iee-black)] uppercase tracking-wider mb-2">
                    Acta de Apertura de Casilla
                </h1>
                <p class="font-bold text-gray-700 text-lg">
                    Institución: <span class="text-[var(--iee-purple)]">{{ $urna->institution_name }}</span> | Folio: {{ $urna->folio }}
                </p>
            </div>

            <div class="mb-10">
                <h3 class="font-montserrat font-black text-xl border-l-8 border-[var(--iee-gold)] pl-3 mb-4 uppercase">Estado Inicial de Planillas</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($planillas as $planilla)
                    <div class="flex justify-between items-center border-4 border-[var(--iee-black)] p-4 bg-white shadow-[4px_4px_0px_var(--iee-gold)] rounded-lg">
                        <div class="flex items-center gap-4">
                            @if(!empty($planilla->photo))
                                <img src="{{ asset($planilla->photo) }}" class="w-12 h-12 rounded-full border-2 border-[var(--iee-black)] object-cover bg-gray-100">
                            @else
                                <img src="{{ asset('img/planillas/circulo.png') }}" class="w-12 h-12 rounded-full border-2 border-[var(--iee-black)] object-cover bg-gray-100 p-1">
                            @endif
                            <span class="font-bold text-lg uppercase">{{ $planilla->name }}</span>
                        </div>
                        <div class="bg-[var(--iee-purple)] text-white border-2 border-[var(--iee-black)] px-4 py-2 font-black text-xl rounded">
                            0 VOTOS
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-[var(--iee-purple-light)] border-4 border-[var(--iee-purple)] p-4 text-center font-bold text-sm text-[var(--iee-black)] mb-10 rounded-xl">
                <i class="bi bi-shield-check text-2xl text-[var(--iee-purple)] block mb-2"></i>
                Se certifica que a las {{ now()->format('H:i:s') }} hrs del día {{ now()->format('d/m/Y') }}, el sistema inicializó correctamente los contadores en ceros para las planillas registradas.
            </div>

            <div class="flex flex-col sm:flex-row justify-center items-center gap-4 flex-wrap mb-8">
                <!-- Botón de Generar PDF (Con Visor Flotante) -->
                <a href="{{ route('votaciones.acta.pdf', $urna->id) }}" data-pdf-modal data-pdf-title="Acta de Apertura - {{ $urna->folio }}" class="w-full sm:w-auto inline-flex justify-center items-center gap-2 px-6 py-4 bg-white border-4 border-[var(--iee-black)] text-[var(--iee-black)] font-montserrat font-black uppercase tracking-widest text-sm rounded-xl shadow-[6px_6px_0px_var(--iee-black)] hover:bg-gray-50 hover:-translate-y-1 transition-transform decoration-none">
                    <i class="bi bi-file-earmark-pdf-fill text-2xl text-red-600"></i> Acta de Apertura
                </a>

                <!-- Botón de Miniprinter (Color Dorado) -->
                <button type="button" id="btn-imprimir-acta" data-url="{{ route('imprimir.acta', $urna->id) }}" class="w-full sm:w-auto inline-flex justify-center items-center gap-2 px-6 py-4 bg-[var(--iee-gold)] border-4 border-[var(--iee-black)] text-[var(--iee-black)] font-montserrat font-black uppercase tracking-widest text-sm rounded-xl shadow-[6px_6px_0px_var(--iee-black)] hover:bg-[#e6d3b3] hover:-translate-y-1 transition-transform">
                    <i class="bi bi-printer-fill text-2xl text-[var(--iee-black)]"></i>Ticket Apertura
                </button>
            </div>

            <!-- SECCIÓN: ACCIÓN SIGUIENTE -->
            <div class="mt-8 pt-8 border-t-4 border-gray-200 flex flex-col items-center justify-center">
                <!-- Botón Único de Entrar al Administrador -->
                <a href="{{ route('dashboard') }}" class="w-full sm:w-auto inline-flex justify-center items-center gap-2 px-10 py-4 bg-[var(--iee-purple)] border-4 border-[var(--iee-black)] text-white font-montserrat font-black uppercase tracking-widest text-lg rounded-xl shadow-[8px_8px_0px_var(--iee-black)] hover:bg-[var(--iee-purple-hover)] hover:-translate-y-1 transition-transform" style="text-decoration: none;">
                    Ir al Administrador <i class="bi bi-arrow-right-square-fill text-2xl"></i>
                </a>
            </div>

        </div> <!-- Fin de la Tarjeta Blanca Principal -->
    </div> <!-- Fin del Contenedor con Fondo Gris -->

    <!-- Librerías, Scripts y Visor Flotante PDF -->
    <script src="{{ asset('js/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('js/app-custom.js') }}"></script>
    @include('partials.visor-pdf')
</x-guest-layout>