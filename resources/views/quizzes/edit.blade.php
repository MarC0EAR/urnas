<x-app-layout>
    <div class="min-h-screen bg-[#fbfbfb] bg-pattern pb-12">
        
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 pt-8">
            <!-- Encabezado -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                <div class="flex items-center gap-4">
                    <a href="{{ route('quizzes.index') }}" class="neo-btn-sm flex items-center justify-center bg-white" style="width: 42px; height: 42px; border: 3px solid var(--iee-purple); color: var(--iee-purple); box-shadow: 3px 3px 0px var(--iee-gold); border-radius: 8px;" title="Volver">
                        <i class="bi bi-arrow-left text-xl"></i>
                    </a>
                    <h2 class="font-montserrat font-black text-3xl text-[var(--iee-purple)] uppercase tracking-wider mb-0" style="text-shadow: 2px 2px 0px var(--iee-gold);">
                        <i class="bi bi-pencil-fill me-2"></i> Editar Consulta
                    </h2>
                </div>
            </div>

            <!-- Formulario Neo-brutalista -->
            <div class="bg-white border-4 border-black rounded-xl p-8 shadow-[8px_8px_0px_black]">
                <form action="{{ route('quizzes.update', $quiz->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        
                        <!-- PIN / Folio (Solo lectura) -->
                        <div class="md:col-span-2 flex justify-center mb-2">
                            <div class="text-center">
                                <label class="block font-montserrat font-black text-gray-500 uppercase tracking-widest text-sm mb-1">PIN de Acceso</label>
                                <input type="text" name="folio" value="{{ $quiz->folio }}" readonly class="text-center font-mono font-black text-4xl bg-gray-200 border-4 border-black rounded-lg p-3 shadow-[4px_4px_0px_black] focus:ring-0 focus:outline-none w-64 text-gray-600">
                            </div>
                        </div>

                        <!-- Título -->
                        <div class="md:col-span-2">
                            <label class="block font-montserrat font-black text-lg uppercase mb-2">Título de la Consulta <span class="text-red-500">*</span></label>
                            <input type="text" name="title" value="{{ old('title', $quiz->title) }}" required class="w-full font-calibri text-lg border-4 border-black rounded-lg p-3 shadow-[4px_4px_0px_black] focus:ring-0 focus:border-[var(--iee-purple)] transition-colors">
                        </div>

                        <!-- Descripción -->
                        <div class="md:col-span-2">
                            <label class="block font-montserrat font-black text-lg uppercase mb-2">Descripción <span class="text-gray-400 text-sm">(Opcional)</span></label>
                            <textarea name="description" rows="3" class="w-full font-calibri text-lg border-4 border-black rounded-lg p-3 shadow-[4px_4px_0px_black] focus:ring-0 focus:border-[var(--iee-purple)] transition-colors">{{ old('description', $quiz->description) }}</textarea>
                        </div>

                        <div class="md:col-span-2 border-t-4 border-black my-2"></div>
                        <h3 class="md:col-span-2 font-montserrat font-black text-xl text-gray-800 uppercase"><i class="bi bi-funnel-fill text-[#C126B8]"></i> Filtros de Participación (Opcional)</h3>

                        <!-- Institución -->
                        <div>
                            <label class="block font-montserrat font-black text-sm uppercase mb-2">Limitar por Institución</label>
                            <select name="fk_institution" id="institutionSelect" class="w-full font-calibri text-lg border-4 border-black rounded-lg p-3 shadow-[4px_4px_0px_black] focus:ring-0 bg-white">
                                <option value="">-- Público General --</option>
                                @foreach($instituciones as $inst)
                                    <option value="{{ $inst->id }}" data-municipio="{{ $inst->fk_municipality }}" {{ $quiz->fk_institution == $inst->id ? 'selected' : '' }}>
                                        {{ $inst->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Municipio -->
                        <div>
                            <label class="block font-montserrat font-black text-sm uppercase mb-2">Limitar por Municipio</label>
                            <select name="fk_municipality" id="municipalitySelect" class="w-full font-calibri text-lg border-4 border-black rounded-lg p-3 shadow-[4px_4px_0px_black] focus:ring-0 bg-white">
                                <option value="">-- Todos --</option>
                                @foreach($municipios as $mun)
                                    <option value="{{ $mun->id }}" {{ $quiz->fk_municipality == $mun->id ? 'selected' : '' }}>
                                        {{ $mun->municipality }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Turno -->
                        <div>
                            <label class="block font-montserrat font-black text-sm uppercase mb-2">Limitar por Turno</label>
                            <select name="fk_shift" class="w-full font-calibri text-lg border-4 border-black rounded-lg p-3 shadow-[4px_4px_0px_black] focus:ring-0 bg-white">
                                <option value="">-- Ambos --</option>
                                @foreach($turnos as $tur)
                                    <option value="{{ $tur->id }}" {{ $quiz->fk_shift == $tur->id ? 'selected' : '' }}>
                                        {{ $tur->shift }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Botón de Actualizar -->
                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="bg-orange-400 hover:bg-orange-500 text-black border-4 border-black rounded-lg px-8 py-3 font-montserrat font-black text-xl uppercase tracking-wider shadow-[6px_6px_0px_black] transition-transform active:translate-y-1 active:shadow-none">
                            <i class="bi bi-arrow-clockwise me-2"></i> Actualizar Cambios
                        </button>
                    </div>
                </form>
            </div>
            
        </div>
    </div>

    
</x-app-layout>