<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center p-4 sm:p-8 font-calibri">
        
        <div class="bg-white border-4 border-[var(--iee-black)] rounded-2xl shadow-[12px_12px_0px_var(--iee-purple)] p-6 sm:p-10 max-w-3xl w-full relative overflow-hidden">
            
            <div class="text-center mb-8 border-b-4 border-[var(--iee-black)] pb-6">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-[var(--iee-gold)] border-4 border-[var(--iee-black)] rounded-full mb-4 shadow-[4px_4px_0px_var(--iee-purple)]">
                    <i class="bi bi-ui-checks text-4xl text-[var(--iee-black)]"></i>
                </div>
                <h1 class="font-montserrat font-black text-3xl sm:text-4xl text-[var(--iee-black)] uppercase tracking-wider mb-2">
                    Apertura de Casilla
                </h1>
                <p class="font-calibri font-bold text-gray-600 text-lg">
                    Verifica los datos de la institución antes de iniciar el proceso de votación.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-10">
                <div class="md:col-span-2 bg-[var(--bg-light)] border-4 border-[var(--iee-black)] p-4 rounded-xl shadow-[4px_4px_0px_var(--iee-gold)]">
                    <span class="block font-montserrat font-black text-[var(--iee-purple)] uppercase text-xs tracking-widest mb-1">Institución</span>
                    <span class="font-calibri font-bold text-2xl text-[var(--iee-black)] uppercase">{{ $urna->name }}</span>
                </div>
                <div class="bg-white border-4 border-[var(--iee-black)] p-4 rounded-xl shadow-[4px_4px_0px_var(--iee-gold)]">
                    <span class="block font-montserrat font-black text-[var(--iee-purple)] uppercase text-xs tracking-widest mb-1">Folio Asignado</span>
                    <span class="font-calibri font-bold text-xl text-[var(--iee-black)]">{{ $urna->folio }}</span>
                </div>
                <div class="bg-white border-4 border-[var(--iee-black)] p-4 rounded-xl shadow-[4px_4px_0px_var(--iee-gold)]">
                    <span class="block font-montserrat font-black text-[var(--iee-purple)] uppercase text-xs tracking-widest mb-1">Municipio</span>
                    <span class="font-calibri font-bold text-xl text-[var(--iee-black)] uppercase">{{ $urna->municipality }}</span>
                </div>
                <div class="bg-white border-4 border-[var(--iee-black)] p-4 rounded-xl shadow-[4px_4px_0px_var(--iee-gold)]">
                    <span class="block font-montserrat font-black text-[var(--iee-purple)] uppercase text-xs tracking-widest mb-1">Turno</span>
                    <span class="font-calibri font-bold text-xl text-[var(--iee-black)] uppercase">{{ $urna->shift }}</span>
                </div>
                <div class="bg-[var(--iee-purple)] border-4 border-[var(--iee-black)] p-4 rounded-xl shadow-[4px_4px_0px_var(--iee-black)]">
                    <span class="block font-montserrat font-black text-[var(--iee-gold)] uppercase text-xs tracking-widest mb-1">Fecha de Jornada</span>
                    <span class="font-calibri font-bold text-xl text-white">{{ now()->format('d / m / Y') }}</span>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                <a href="{{ route('votaciones.index') }}" class="w-full sm:w-auto flex justify-center items-center gap-2 px-6 py-4 bg-white border-4 border-[var(--iee-black)] text-[var(--iee-black)] font-montserrat font-black uppercase tracking-widest text-md rounded-xl shadow-[6px_6px_0px_var(--iee-black)] hover:bg-gray-100 hover:-translate-y-1 transition-transform decoration-none">
                    <i class="bi bi-x-circle-fill text-xl text-red-600"></i> Cancelar
                </a>

                <form method="POST" action="{{ route('votaciones.abrir', $urna->id) }}" class="m-0 w-full sm:w-auto form-iniciar">
                    @csrf
                    <button type="submit" class="w-full flex justify-center items-center gap-2 px-8 py-4 bg-[var(--iee-gold)] border-4 border-[var(--iee-black)] text-[var(--iee-black)] font-montserrat font-black uppercase tracking-widest text-lg rounded-xl shadow-[6px_6px_0px_var(--iee-purple)] hover:bg-[#e6d3b3] hover:-translate-y-1 transition-transform cursor-pointer">
                        Iniciar Votación <i class="bi bi-box-arrow-in-right text-2xl"></i>
                    </button>
                </form>
            </div>
        </div>
        
        <div class="mt-8 text-center font-calibri font-bold text-gray-500 text-sm tracking-wide">
            INSTITUTO ESTATAL ELECTORAL DE AGUASCALIENTES
        </div>
    </div>
    <!-- 1. PRIMERO cargamos la librería de SweetAlert2 -->
    <script src="{{ asset('js/sweetalert2.min.js') }}"></script>
    
    <!-- 2. DESPUÉS cargamos tu lógica personalizada que usa la librería -->
    <script src="{{ asset('js/alertas.js') }}"></script>
</x-guest-layout>