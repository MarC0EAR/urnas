<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-light)] bg-pattern py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Botón Volver (Fuera del encabezado) -->
            <div class="mb-6">
                <a href="{{ route('elecciones.index') }}"
                   class="neo-btn-primary inline-flex items-center gap-2 px-5 py-2.5 bg-white font-montserrat font-black text-sm uppercase tracking-wider rounded-xl transition-transform hover:-translate-y-0.5"
                   style="border: 3px solid var(--iee-black); color: var(--iee-purple); box-shadow: 5px 5px 0px var(--iee-gold); text-decoration: none;">
                    <i class="bi bi-arrow-left text-lg"></i>
                    <span>Volver a Elecciones</span>
                </a>
            </div>

            <!-- Alertas de Éxito y Errores de Validación -->
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border-4 border-green-700 text-green-900 font-bold rounded-xl shadow-[4px_4px_0px_#15803d] flex items-center justify-between">
                    <span><i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}</span>
                    <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-100 border-4 border-red-600 text-red-900 font-bold rounded-xl shadow-[4px_4px_0px_#dc2626]">
                    <div class="flex items-center mb-1">
                        <i class="bi bi-exclamation-triangle-fill me-2 text-lg"></i>
                        <span>No se pudo guardar la planilla:</span>
                    </div>
                    <ul class="list-disc list-inside text-sm mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Encabezado de la Elección -->
            <div class="bg-white border-4 border-[var(--iee-black)] rounded-xl p-6 shadow-[8px_8px_0px_var(--iee-purple)] mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <h2 class="font-montserrat font-black text-2xl text-[var(--iee-black)] uppercase tracking-wider mb-0">
                        Configuración de Planillas
                    </h2>
                    <p class="font-calibri text-gray-600 font-bold mt-1 mb-0">
                        {{ $urna->institution_name }} • Turno {{ $urna->shift }}
                    </p>
                </div>

                <div class="text-right">
                    <span class="bg-gray-100 text-[var(--iee-black)] px-3 py-1 rounded-md border-2 border-gray-300 font-black text-sm uppercase tracking-widest">
                        Folio: #{{ $urna->id }}
                    </span>
                </div>
            </div>

            <!-- Botonera Principal -->
            <div class="flex flex-col md:flex-row justify-end items-center gap-4 mb-8">
                @if(in_array(Auth::user()->fk_user_type, [1, 2]))

                <!-- Botón de Exportar -->
                <a href="{{ route('elecciones.exportar', $urna->id) }}" class="neo-btn-primary w-full md:w-auto px-6 text-center" style="background-color: var(--iee-gold); border-color: var(--iee-black); color: var(--iee-black); box-shadow: 5px 5px 0px var(--iee-black);" title="Descargar respaldo de la elección en ZIP (JSON + imágenes)">
                    <i class="bi bi-file-earmark-zip-fill me-2 text-xl"></i>
                    <span class="text-lg font-bold">Exportar Elección</span>
                </a>

                <!-- Botón de Agregar Planilla -->
                <button type="button" data-bs-toggle="modal" data-bs-target="#crearPlanillaModal" class="neo-btn-primary w-full md:w-auto px-8 text-center" style="border-color: var(--iee-purple); color: var(--iee-purple); box-shadow: 5px 5px 0px var(--iee-purple); background-color: #fff;">
                    <i class="bi bi-person-lines-fill me-2 text-xl"></i>
                    <span class="text-lg">Agregar Planilla</span>
                </button>

                @endif
            </div>

            <!-- Tabla de Planillas -->
            <div class="neo-table-container">
                <table class="neo-table">
                    <thead>
                        <tr>
                            <th class="text-center">Logo / Color</th>
                            <th>Nombre de Planilla</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($planillas as $planilla)
                        <tr>
                            <td class="text-center">
                                <div class="w-12 h-12 rounded-full border-2 border-[var(--iee-black)] overflow-hidden mx-auto shadow-[3px_3px_0px_var(--iee-gold)]">
                                    <img src="{{ asset($planilla->photo ?? 'img/planillas/circulo.png') }}" alt="Logo" class="w-full h-full object-cover bg-gray-100">
                                </div>
                            </td>
                            <td class="font-bold text-lg text-[var(--iee-purple)]">{{ $planilla->name }}</td>
                            <td class="text-center">
                                @if($planilla->active == 1)
                                    <span class="neo-badge badge-active">Activa</span>
                                @else
                                    <span class="neo-badge badge-inactive">Inactiva</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Botón Ver/Gestionar Miembros -->
                                    <a href="{{ route('planillas.miembros', $planilla->id) }}" class="neo-btn-sm" style="border-color: #2e7d32; color: #2e7d32; box-shadow: 3px 3px 0px #2e7d32;" title="Gestionar Integrantes de la Planilla">
                                        <i class="bi bi-people-fill"></i>
                                    </a>

                                    @if(in_array(Auth::user()->fk_user_type, [1, 2]))
                                        <!-- Botón Editar -->
                                        <button type="button" class="neo-btn-sm btn-edit" title="Editar Planilla"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editarPlanillaModal"
                                            data-id="{{ $planilla->id }}"
                                            data-name="{{ $planilla->name }}">
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>

                                        <!-- Botón Eliminar (Adaptado a SweetAlert2) -->
                                        <form action="{{ route('planillas.destroy', $planilla->id) }}" method="POST" class="m-0 p-0 form-eliminar-sweet" data-mensaje="ATENCIÓN: Se eliminarán también todos los candidatos asociados a esta planilla.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="neo-btn-sm btn-delete" title="Eliminar Planilla">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-10 text-gray-500 font-bold">
                                <i class="bi bi-clipboard-x text-3xl block mb-2"></i>
                                Aún no hay planillas registradas para esta elección.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <!-- MODAL AGREGAR PLANILLA -->
    <div class="modal fade" id="crearPlanillaModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content neo-modal">
                <div class="modal-header neo-modal-header" style="background-color: var(--iee-purple); border-color: var(--iee-purple);">
                    <h5 class="modal-title neo-modal-title">
                        <i class="bi bi-person-lines-fill me-2"></i> Nueva Planilla
                    </h5>
                    <button type="button" class="btn-close btn-close-neo" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <form method="POST" action="{{ route('planillas.store', $urna->id) }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label neo-label">Nombre de la Planilla</label>
                            <input class="form-control neo-input" type="text" name="name" required placeholder="Ej. Planilla Roja">
                        </div>

                        <div class="mb-4">
                            <label class="form-label neo-label block mb-2">Tipo de Imagen</label>
                            <div class="flex gap-4">
                                <label class="flex items-center gap-2 font-bold cursor-pointer">
                                    <input type="radio" name="tipo_imagen" value="precargada" checked>
                                    Color / Precargada
                                </label>
                                <label class="flex items-center gap-2 font-bold cursor-pointer">
                                    <input type="radio" name="tipo_imagen" value="subir">
                                    Subir Imagen Propia
                                </label>
                            </div>
                        </div>

                        <!-- Galería de Imágenes Precargadas -->
                        <div id="div_precargada" class="mb-4 bg-gray-50 p-3 rounded-lg border-2 border-gray-200">
                            <label class="form-label neo-label block mb-3">Selecciona un Color/Logo</label>
                            <div class="grid grid-cols-3 sm:grid-cols-4 gap-3 max-h-60 overflow-y-auto p-2">
                                @foreach($precargadas as $index => $foto)
                                    <div>
                                        <input type="radio" name="foto_precargada" id="foto_{{ $index }}" value="{{ $foto }}" class="peer hidden" {{ $index === 0 ? 'checked' : '' }}>
                                        <label for="foto_{{ $index }}" class="cursor-pointer flex flex-col items-center justify-center p-2 bg-white border-2 border-gray-300 rounded-lg hover:bg-gray-100 transition-all peer-checked:border-[var(--iee-purple)] peer-checked:bg-purple-50 peer-checked:shadow-[4px_4px_0px_var(--iee-purple)]">
                                            <img src="{{ asset('img/planillas/' . $foto) }}" alt="Logo" class="w-12 h-12 object-contain mb-2">
                                            <span class="text-xs font-bold text-center text-gray-700 capitalize">
                                                {{ str_replace('.png', '', $foto) }}
                                            </span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Input para Subir Imagen -->
                        <div id="div_subir" class="mb-4 hidden bg-gray-50 p-3 rounded-lg border-2 border-gray-200">
                            <label class="form-label neo-label">Selecciona el Archivo</label>
                            <input id="input_foto_subida" class="form-control neo-input" type="file" name="foto_subida" accept="image/*">
                            <small class="text-gray-500 mt-1 block font-bold">Máx: 4MB.</small>
                        </div>

                        <div class="mt-4 pt-3 border-t-2 border-gray-100 text-end">
                            <button type="submit" class="neo-btn-submit w-auto">
                                <i class="bi bi-floppy-fill me-2"></i> Guardar Planilla
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL EDITAR PLANILLA -->
    <div class="modal fade" id="editarPlanillaModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content neo-modal">
                <div class="modal-header neo-modal-header" style="background-color: var(--iee-gold); border-color: var(--iee-gold);">
                    <h5 class="modal-title neo-modal-title" style="color: var(--iee-black);">
                        <i class="bi bi-pencil-square me-2"></i> Editar Planilla
                    </h5>
                    <button type="button" class="btn-close btn-close-neo" data-bs-dismiss="modal" style="border-color: var(--iee-gold);"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <form id="formEditarPlanilla" method="POST" action="" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label neo-label">Nombre de la Planilla</label>
                            <input id="edit_name" class="form-control neo-input" type="text" name="name" required style="border-color: var(--iee-gold);">
                        </div>

                        <div class="mb-4">
                            <label class="form-label neo-label block mb-2">Actualizar Logo / Imagen <span class="text-xs text-gray-400 lowercase">(Opcional)</span></label>
                            <div class="flex flex-wrap gap-4">
                                <label class="flex items-center gap-2 font-bold cursor-pointer text-sm">
                                    <input type="radio" name="tipo_imagen_edit" value="mantener" checked>
                                    Mantener Actual
                                </label>
                                <label class="flex items-center gap-2 font-bold cursor-pointer text-sm">
                                    <input type="radio" name="tipo_imagen_edit" value="precargada">
                                    Elegir Precargada
                                </label>
                                <label class="flex items-center gap-2 font-bold cursor-pointer text-sm">
                                    <input type="radio" name="tipo_imagen_edit" value="subir">
                                    Subir Nueva
                                </label>
                            </div>
                        </div>

                        <!-- Galería de Imágenes Precargadas (Edición) -->
                        <div id="div_precargada_edit" class="mb-4 hidden bg-gray-50 p-3 rounded-lg border-2 border-gray-200">
                            <label class="form-label neo-label block mb-3">Selecciona un Nuevo Logo</label>
                            <div class="grid grid-cols-3 sm:grid-cols-4 gap-3 max-h-60 overflow-y-auto p-2">
                                @foreach($precargadas as $index => $foto)
                                    <div>
                                        <input type="radio" name="foto_precargada" id="edit_foto_{{ $index }}" value="{{ $foto }}" class="peer hidden" {{ $index === 0 ? 'checked' : '' }}>
                                        <label for="edit_foto_{{ $index }}" class="cursor-pointer flex flex-col items-center justify-center p-2 bg-white border-2 border-gray-300 rounded-lg hover:bg-gray-100 transition-all peer-checked:border-[var(--iee-gold)] peer-checked:bg-yellow-50 peer-checked:shadow-[4px_4px_0px_var(--iee-gold)]">
                                            <img src="{{ asset('img/planillas/' . $foto) }}" alt="Logo" class="w-12 h-12 object-contain mb-2">
                                            <span class="text-xs font-bold text-center text-gray-700 capitalize">
                                                {{ str_replace('.png', '', $foto) }}
                                            </span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Input para Subir Nueva Imagen -->
                        <div id="div_subir_edit" class="mb-4 hidden bg-gray-50 p-3 rounded-lg border-2 border-gray-200">
                            <label class="form-label neo-label">Selecciona el Archivo</label>
                            <input id="input_foto_edit" class="form-control neo-input" type="file" name="foto_subida" accept="image/*" style="border-color: var(--iee-gold);">
                            <small class="text-gray-500 mt-1 block font-bold">Máx: 4MB.</small>
                        </div>

                        <div class="mt-4 pt-3 border-t-2 border-gray-100 text-end">
                            <button type="submit" class="neo-btn-submit w-auto" style="background-color: var(--iee-gold); border-color: var(--iee-gold); color: var(--iee-black); box-shadow: 6px 6px 0px var(--iee-purple);">
                                <i class="bi bi-floppy-fill me-2"></i> Actualizar Planilla
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Librería SweetAlert2 -->
    <script src="{{ asset('js/sweetalert2.min.js') }}"></script>

    <!-- Inyección de rutas dinámicas -->
    <script>
        window.PlanillasConfig = {
            routes: {
                update: "{{ route('planillas.update', ':id') }}"
            }
        };
    </script>

    <!-- Script global centralizado -->
    <script src="{{ asset('js/app-custom.js') }}"></script>
</x-app-layout>
