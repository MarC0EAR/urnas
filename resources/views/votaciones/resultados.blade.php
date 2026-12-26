<x-guest-layout>
    <div class="min-h-screen bg-[var(--bg-light)] p-4 sm:p-8 flex flex-col items-center font-calibri">

        <!-- Tarjeta Principal de Resultados -->
        <div class="w-full max-w-4xl bg-white border-4 border-[var(--iee-black)] rounded-2xl p-8 sm:p-12 shadow-[16px_16px_0px_var(--iee-black)]">

            <!-- Barra superior con Logos e Institución -->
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

            <!-- Encabezado de Resultados -->
            <div class="text-center border-b-4 border-[var(--iee-black)] pb-8 mb-8">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-[var(--iee-gold)] border-4 border-[var(--iee-black)] rounded-full mb-4 shadow-[4px_4px_0px_var(--iee-purple)]">
                    <i class="bi bi-bar-chart-fill text-5xl text-[var(--iee-black)]"></i>
                </div>
                <h1 class="font-montserrat font-black text-4xl md:text-5xl text-[var(--iee-black)] uppercase tracking-widest mb-4">
                    Resultados Finales
                </h1>
                <p class="font-bold text-gray-700 text-xl">
                    Institución: <span class="text-[var(--iee-purple)]">{{ $urna->institution_name }}</span> | Folio: {{ $urna->folio }}
                </p>
                <div class="mt-4 inline-block bg-[var(--iee-purple-light)] border-2 border-[var(--iee-purple)] px-4 py-2 rounded-lg font-black text-[var(--iee-purple)] uppercase tracking-widest text-sm">
                    Total de Votos Emitidos: {{ $totalVotos }}
                </div>
            </div>

            <!-- Lista de Resultados -->
            <div class="flex flex-col gap-8">
                @foreach($planillasStats as $index => $resultado)
                    <div class="flex flex-col sm:flex-row justify-between items-stretch bg-white border-4 {{ $index === 0 ? 'border-[var(--iee-gold)] shadow-[8px_8px_0px_var(--iee-gold)]' : 'border-[var(--iee-black)] shadow-[4px_4px_0px_var(--iee-black)]' }} rounded-xl transition-transform relative">

                        @if($index === 0)
                            <div class="absolute -top-4 -left-4 bg-[var(--iee-gold)] border-4 border-[var(--iee-black)] text-[var(--iee-black)] w-12 h-12 flex items-center justify-center rounded-full font-black text-xl z-10 rotate-12">
                                <i class="bi bi-trophy-fill"></i>
                            </div>
                        @endif

                        <!-- Datos Generales (Izquierda) -->
                        <div class="flex flex-1 flex-col justify-center p-4 pl-6">
                            <div class="flex items-center gap-6">
                                <div class="w-16 h-16 rounded-full border-4 border-[var(--iee-black)] overflow-hidden bg-gray-200 shrink-0">
                                    @if(!empty($resultado->photo))
                                        <img src="{{ asset($resultado->photo) }}" class="w-full h-full object-cover">
                                    @else
                                        <img src="{{ asset('img/planillas/circulo.png') }}" class="w-full h-full object-cover p-2 bg-gray-100">
                                    @endif
                                </div>
                                <h2 class="font-montserrat font-black text-2xl uppercase text-[var(--iee-black)]">
                                    {{ $resultado->name }}
                                </h2>
                            </div>

                            <!-- Desglose por Casillas -->
                            <div class="mt-4 flex flex-wrap gap-2 pl-2">
                                @forelse($resultado->desglose as $detalle)
                                    <span class="bg-gray-100 border-2 border-gray-300 text-gray-700 px-3 py-1 rounded text-xs font-bold shadow-[2px_2px_0px_#d1d5db]">
                                        <i class="bi bi-display me-1"></i> Casilla {{ $detalle->booth_number ?: 'General' }}: <span class="text-[var(--iee-purple)]">{{ $detalle->votes }} vts</span>
                                    </span>
                                @empty
                                    <span class="bg-gray-100 border-2 border-gray-300 text-gray-500 px-3 py-1 rounded text-xs font-bold">
                                        Sin votos registrados
                                    </span>
                                @endforelse
                            </div>
                        </div>

                        <!-- Conteo Total (Derecha) -->
                        <div class="flex items-center justify-center {{ $index === 0 ? 'bg-[var(--iee-gold)] text-[var(--iee-black)]' : 'bg-[var(--iee-purple)] text-white' }} border-l-4 border-[var(--iee-black)] px-10 py-6 font-black text-4xl rounded-r-lg">
                            <div class="text-center">
                                {{ $resultado->total_votes }} <span class="text-sm tracking-widest block text-center mt-1">VOTOS TOTALES</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Botones de Acción (PDF con Visor Flotante, Miniprinter, Salir) -->
            <div class="mt-12 flex flex-col sm:flex-row justify-center items-center gap-4 border-t-4 border-gray-100 pt-8 flex-wrap">
                <a href="{{ route('votaciones.resultados.pdf', $urna->id) }}" data-pdf-modal data-pdf-title="Acta de Resultados Finales - {{ $urna->folio }}" class="w-full sm:w-auto inline-flex justify-center items-center gap-2 px-6 py-4 bg-white border-4 border-[var(--iee-black)] text-[var(--iee-black)] font-montserrat font-black uppercase tracking-widest text-sm rounded-xl shadow-[6px_6px_0px_var(--iee-black)] hover:bg-gray-50 hover:-translate-y-1 transition-transform decoration-none">
                    <i class="bi bi-file-earmark-pdf-fill text-2xl text-red-600"></i> Acta Resultados
                </a>

                <a href="{{ route('votaciones.jornada.pdf', $urna->id) }}" data-pdf-modal data-pdf-title="Acta de Jornada - {{ $urna->folio }}" class="w-full sm:w-auto inline-flex justify-center items-center gap-2 px-6 py-4 bg-white border-4 border-[var(--iee-black)] text-[var(--iee-black)] font-montserrat font-black uppercase tracking-widest text-sm rounded-xl shadow-[6px_6px_0px_var(--iee-purple)] hover:bg-gray-50 hover:-translate-y-1 transition-transform decoration-none">
                    <i class="bi bi-file-earmark-text-fill text-2xl text-[var(--iee-purple)]"></i> Acta Jornada
                </a>

                <button type="button" id="btn-imprimir-acta" data-url="{{ route('imprimir.resultados', $urna->id) }}" class="w-full sm:w-auto inline-flex justify-center items-center gap-2 px-6 py-4 bg-[var(--iee-gold)] border-4 border-[var(--iee-black)] text-[var(--iee-black)] font-montserrat font-black uppercase tracking-widest text-sm rounded-xl shadow-[6px_6px_0px_var(--iee-black)] hover:bg-[#e6d3b3] hover:-translate-y-1 transition-transform">
                    <i class="bi bi-printer-fill text-2xl text-[var(--iee-black)]"></i>Ticket Clausura
                </button>

                <a href="{{ route('votaciones.index') }}" class="w-full sm:w-auto inline-flex justify-center items-center gap-2 px-10 py-4 bg-[var(--iee-purple)] border-4 border-[var(--iee-black)] text-white font-montserrat font-black uppercase tracking-widest text-lg rounded-xl shadow-[8px_8px_0px_var(--iee-black)] hover:bg-[var(--iee-purple-hover)] hover:-translate-y-1 transition-transform decoration-none">
                    <i class="bi bi-house-door-fill text-2xl"></i> Volver al Inicio
                </a>
            </div>

        </div>
    </div>

    <!-- Librerías, Scripts Centralizados y Visor Flotante PDF -->
    <script src="{{ asset('js/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('js/app-custom.js') }}"></script>
    @include('partials.visor-pdf')
</x-guest-layout>