<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-light)] bg-pattern py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Botón Volver (Fuera del encabezado) -->
            <div class="mb-6">
                <a href="{{ route('elecciones.configurar', $urna->id) }}"
                   class="neo-btn-primary inline-flex items-center gap-2 px-5 py-2.5 bg-white font-montserrat font-black text-sm uppercase tracking-wider rounded-xl transition-transform hover:-translate-y-0.5"
                   style="border: 3px solid var(--iee-black); color: var(--iee-purple); box-shadow: 5px 5px 0px var(--iee-gold); text-decoration: none;">
                    <i class="bi bi-arrow-left text-lg"></i>
                    <span>Volver a Planillas</span>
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
                        <span>No se pudo guardar la información:</span>
                    </div>
                    <ul class="list-disc list-inside text-sm mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Encabezado de la Planilla -->
            <div class="bg-white border-4 border-[var(--iee-black)] rounded-xl p-6 shadow-[8px_8px_0px_var(--iee-gold)] mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full border-4 border-[var(--iee-purple)] overflow-hidden bg-gray-50 shadow-[4px_4px_0px_var(--iee-black)] flex-shrink-0">
                        <img src="{{ asset($planilla->photo ?? 'img/planillas/circulo.png') }}" alt="Logo" class="w-full h-full object-contain p-1">
                    </div>
                    <div>
                        <h2 class="font-montserrat font-black text-2xl text-[var(--iee-black)] uppercase tracking-wider mb-0">
                            {{ $planilla->name }}
                        </h2>
                        <p class="font-calibri text-gray-600 font-bold mt-1 mb-0">
                            Gestión de Candidaturas y Postulaciones
                        </p>
                    </div>
                </div>

                <div class="text-right">
                    @if(in_array(Auth::user()->fk_user_type, [1, 2]))
                    <button type="button" data-bs-toggle="modal" data-bs-target="#crearMiembroModal" class="neo-btn-primary" style="border-color: #2e7d32; color: #2e7d32; box-shadow: 5px 5px 0px #2e7d32; background-color: #fff;">
                        <i class="bi bi-person-plus-fill me-2"></i> Registrar Candidatura
                    </button>
                    @endif
                </div>
            </div>

            <!-- Tabla de Miembros -->
            <div class="neo-table-container">
                <table class="neo-table">
                    <thead>
                        <tr>
                            <th class="text-center">Foto</th>
                            <th>Nombre </th>
                            <th class="text-center">Cargo</th>
                            <th class="text-center">Género</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($miembros as $miembro)
                        <tr>
                            <td class="text-center">
                                <div class="w-10 h-10 rounded-lg border-2 border-[var(--iee-black)] overflow-hidden mx-auto">
                                    <img src="{{ asset($miembro->photo ?? ($miembro->gender == 'Mujer' ? 'img/candidatos/default_mujer.png' : 'img/candidatos/default_hombre.png')) }}" alt="Foto" class="w-full h-full object-cover">
                                </div>
                            </td>
                            <td class="font-bold text-[var(--iee-black)]">{{ $miembro->name }}</td>
                            <td class="text-center">
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-md border-2 border-gray-300 font-bold text-xs uppercase">
                                    {{ $miembro->cargo }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if($miembro->gender == 'Mujer')
                                    <span class="text-[var(--iee-purple)] font-bold"><i class="bi bi-gender-female me-1"></i> Femenino</span>
                                @else
                                    <span class="text-blue-600 font-bold"><i class="bi bi-gender-male me-1"></i> Masculino</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="flex items-center justify-center gap-2">
                                    @if(in_array(Auth::user()->fk_user_type, [1, 2]))
                                        <!-- Botón Editar -->
                                        <button type="button" class="neo-btn-sm btn-edit" title="Editar Integrante"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editarMiembroModal"
                                            data-id="{{ $miembro->id }}"
                                            data-name="{{ $miembro->name }}"
                                            data-position="{{ $miembro->fk_position_slate }}"
                                            data-gender="{{ $miembro->gender }}">
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>

                                        <!-- Botón Eliminar (Adaptado a SweetAlert2) -->
                                        <form action="{{ route('miembros.destroy', $miembro->id) }}" method="POST" class="m-0 p-0 form-eliminar-sweet" data-mensaje="¿Seguro que deseas eliminar a este candidato de la planilla?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="neo-btn-sm btn-delete" title="Eliminar">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    @else
                                        <i class="bi bi-lock-fill text-gray-400 text-lg" title="Modo Lectura"></i>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-10 text-gray-500 font-bold">
                                <i class="bi bi-people text-3xl block mb-2"></i>
                                La planilla está vacía. Registra a las candidaturas.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <!-- MODAL AGREGAR MIEMBRO -->
    @if(in_array(Auth::user()->fk_user_type, [1, 2]))
    <div class="modal fade" id="crearMiembroModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content neo-modal">
                <div class="modal-header neo-modal-header" style="background-color: var(--iee-black); border-color: var(--iee-black);">
                    <h5 class="modal-title neo-modal-title">
                        <i class="bi bi-person-badge-fill me-2"></i> Registrar Candidatura
                    </h5>
                    <button type="button" class="btn-close btn-close-neo" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 text-start">

                    <form method="POST" action="{{ route('miembros.store', $planilla->id) }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label neo-label">Nombre Completo</label>
                            <input class="form-control neo-input" type="text" name="name" required placeholder="Ej. Ana Pérez">
                        </div>

                        <div class="mb-3">
                            <label class="form-label neo-label">Cargo a postular</label>
                            <select name="fk_position_slate" class="form-select neo-input" required>
                                <option value="" disabled selected>Seleccione el cargo...</option>
                                @foreach($posiciones as $pos)
                                    <option value="{{ $pos->id }}">{{ $pos->position }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label neo-label block mb-2">Género</label>
                            <select name="gender" id="genderSelect" class="form-select neo-input" required>
                                <option value="" disabled selected>Seleccione...</option>
                                <option value="Mujer">Femenino</option>
                                <option value="Hombre">Masculino</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label neo-label block mb-2">Fotografía</label>
                            <div class="flex gap-4">
                                <label class="flex items-center gap-2 font-bold cursor-pointer text-sm">
                                    <input type="radio" name="tipo_foto" value="default" checked>
                                    Avatar Automático
                                </label>
                                <label class="flex items-center gap-2 font-bold cursor-pointer text-sm">
                                    <input type="radio" name="tipo_foto" value="subir">
                                    Subir Fotografía Real
                                </label>
                            </div>
                        </div>

                        <!-- Feedback Visual para Avatar por Defecto -->
                        <div id="div_foto_default" class="mb-4 bg-gray-50 p-3 rounded-lg border-2 border-gray-200 text-center flex flex-col items-center justify-center">
                            <i id="icono_genero" class="bi bi-person-circle text-4xl text-gray-400 mb-2"></i>
                            <span id="texto_genero" class="text-sm font-bold text-gray-500">Selecciona un género para asignar el avatar predeterminado.</span>
                        </div>

                        <!-- Input para Subir Imagen Propia -->
                        <div id="div_foto_subir" class="mb-4 hidden bg-gray-50 p-3 rounded-lg border-2 border-gray-200">
                            <label class="form-label neo-label">Selecciona el Archivo</label>
                            <input id="input_foto_candidato" class="form-control neo-input" type="file" name="foto_subida" accept="image/*">
                            <small class="text-gray-500 mt-1 block font-bold"> Máx: 4MB.</small>
                        </div>

                        <div class="mt-4 pt-3 border-t-2 border-gray-100 text-end">
                            <button type="submit" class="neo-btn-submit w-auto" style="background-color: var(--iee-black); border-color: var(--iee-black); box-shadow: 6px 6px 0px var(--iee-gold);">
                                <i class="bi bi-floppy-fill me-2"></i> Guardar
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- MODAL EDITAR MIEMBRO -->
    @if(in_array(Auth::user()->fk_user_type, [1, 2]))
    <div class="modal fade" id="editarMiembroModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content neo-modal">
                <div class="modal-header neo-modal-header" style="background-color: var(--iee-gold); border-color: var(--iee-gold);">
                    <h5 class="modal-title neo-modal-title" style="color: var(--iee-black);">
                        <i class="bi bi-pencil-square me-2"></i> Editar
                    </h5>
                    <button type="button" class="btn-close btn-close-neo" data-bs-dismiss="modal" style="border-color: var(--iee-gold);"></button>
                </div>
                <div class="modal-body p-4 text-start">

                    <form id="formEditarMiembro" method="POST" action="" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label neo-label">Nombre Completo</label>
                            <input id="edit_name" class="form-control neo-input" type="text" name="name" required style="border-color: var(--iee-gold);">
                        </div>

                        <div class="mb-3">
                            <label class="form-label neo-label">Cargo a postular</label>
                            <select id="edit_position" name="fk_position_slate" class="form-select neo-input" required style="border-color: var(--iee-gold);">
                                @foreach($posiciones as $pos)
                                    <option value="{{ $pos->id }}">{{ $pos->position }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label neo-label block mb-2">Género</label>
                            <select id="edit_gender" name="gender" class="form-select neo-input" required style="border-color: var(--iee-gold);">
                                <option value="Mujer">Femenino</option>
                                <option value="Hombre">Masculino</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label neo-label block mb-2">Actualizar Fotografía <span class="text-xs text-gray-400 lowercase">(Opcional)</span></label>
                            <div class="flex gap-4">
                                <label class="flex items-center gap-2 font-bold cursor-pointer text-sm">
                                    <input type="radio" name="tipo_foto_edit" value="mantener" checked>
                                    Mantener Actual
                                </label>
                                <label class="flex items-center gap-2 font-bold cursor-pointer text-sm">
                                    <input type="radio" name="tipo_foto_edit" value="default">
                                    Avatar Automático
                                </label>
                                <label class="flex items-center gap-2 font-bold cursor-pointer text-sm">
                                    <input type="radio" name="tipo_foto_edit" value="subir">
                                    Subir Nueva
                                </label>
                            </div>
                        </div>

                        <!-- Input para Subir Nueva Imagen -->
                        <div id="div_foto_subir_edit" class="mb-4 hidden bg-gray-50 p-3 rounded-lg border-2 border-gray-200">
                            <label class="form-label neo-label">Selecciona el Archivo</label>
                            <input id="input_foto_edit" class="form-control neo-input" type="file" name="foto_subida" accept="image/*" style="border-color: var(--iee-gold);">
                            <small class="text-gray-500 mt-1 block font-bold"> Máx: 4MB.</small>
                        </div>

                        <div class="mt-4 pt-3 border-t-2 border-gray-100 text-end">
                            <button type="submit" class="neo-btn-submit w-auto" style="background-color: var(--iee-gold); border-color: var(--iee-gold); color: var(--iee-black); box-shadow: 6px 6px 0px var(--iee-purple);">
                                <i class="bi bi-floppy-fill me-2"></i> Actualizar Candidato
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Librería SweetAlert2 -->
    <script src="{{ asset('js/sweetalert2.min.js') }}"></script>

    <!-- Inyección de rutas dinámicas -->
    <script>
        window.MiembrosConfig = {
            routes: {
                update: "{{ route('miembros.update', ':id') }}"
            }
        };
    </script>

    <!-- Script global centralizado -->
    <script src="{{ asset('js/app-custom.js') }}"></script>
</x-app-layout>