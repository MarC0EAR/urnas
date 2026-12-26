<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-light)] bg-pattern py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Encabezado de la Sección -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">

                <div class="flex items-center gap-4">
                    <a href="{{ route('dashboard') }}" class="neo-btn-sm" style="width: 42px; height: 42px; border-color: var(--iee-purple); color: var(--iee-purple); box-shadow: 3px 3px 0px var(--iee-gold); text-decoration: none;" title="Volver al Inicio">
                        <i class="bi bi-arrow-left text-xl"></i>
                    </a>
                    <h2 class="font-montserrat font-black text-3xl text-[var(--iee-purple)] uppercase tracking-wider mb-0" style="text-shadow: 2px 2px 0px var(--iee-gold);">
                        <i class="bi bi-box-seam-fill me-2"></i> Elecciones {{ $verInactivos ?? false ? 'Inactivas' : 'Activas' }}
                    </h2>
                </div>

                <!-- Botones de Acción Derecho -->
                <div class="flex gap-3">
                    @if($verInactivos ?? false)
                        <a href="{{ route('elecciones.index') }}" class="neo-btn-primary" style="border-color: #2e7d32; color: #2e7d32; box-shadow: 5px 5px 0px #2e7d32;">
                            <i class="bi bi-check-circle-fill me-1"></i> Ver Activas
                        </a>
                    @else
                        <a href="{{ route('elecciones.index', ['estado' => 'inactivos']) }}" class="neo-btn-primary" style="border-color: var(--iee-black); color: var(--iee-black); box-shadow: 5px 5px 0px var(--iee-black);">
                            <i class="bi bi-x-circle-fill me-1"></i> Ver Inactivas
                        </a>
                    @endif

                    @if(in_array(Auth::user()->fk_user_type, [1, 2]))
                        <button type="button" class="neo-btn-primary" style="background-color: var(--iee-gold); border-color: var(--iee-black); color: var(--iee-black); box-shadow: 5px 5px 0px var(--iee-black);" data-bs-toggle="modal" data-bs-target="#importarEleccionModal">
                            <i class="bi bi-plus-lg me-1"></i> Importar Elección
                        </button>
                        <button type="button" class="neo-btn-primary" data-bs-toggle="modal" data-bs-target="#crearUrnaModal">
                            <i class="bi bi-plus-lg me-1"></i> Nueva
                        </button>
                    @endif
                </div>
            </div>

            <!-- BLOQUE DE ÉXITO Y ERRORES (Fuera del flex del encabezado) -->
            @if(session('success'))
                <div class="bg-green-100 border-4 border-green-800 text-green-900 p-4 mb-6 font-bold shadow-[6px_6px_0px_#166534] flex justify-between items-center">
                    <span><i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}</span>
                    <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
                </div>
            @endif

           @if ($errors->any())
    <div class="bg-red-100 border-4 border-red-800 text-red-900 p-4 mb-6 shadow-[6px_6px_0px_#991b1b]">
        <h4 class="font-black font-montserrat uppercase mb-2">
            <i class="bi bi-exclamation-triangle-fill"></i> Atención:
        </h4>
        <ul class="list-disc font-calibri font-bold ml-5 text-lg">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

            <!-- Tabla de Datos -->
            <div class="neo-table-container" id="contenedorElecciones">
                <table id="tablaElecciones" class="neo-table text-sm w-100">
                    <thead>
                        <tr>
                            <th class="text-center">ID</th>
                            <th class="text-left">Institución</th>
                            <th class="text-center">Nivel</th>
                            <th class="text-center">Turno</th>
                            <th class="text-center">Apertura</th>
                            <th class="text-center">Cierre</th>
                            <th class="text-left">Creador</th>
                            <th class="text-center">Tickets</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($urnas as $urna)
                        <tr>
                            <td class="text-center text-gray-500 font-bold" data-order="{{ $urna->id }}">#{{ $urna->id }}</td>

                            <td class="font-bold text-[var(--iee-purple)] min-w-[150px] whitespace-normal">
                                {{ $urna->institution_name ?? 'N/A' }}
                            </td>

                            <td class="text-center font-bold text-gray-700">
                                {{ $urna->academic_level ?? 'N/A' }}
                            </td>

                            <td class="text-center">
                                <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded-md border border-gray-300 font-bold text-xs uppercase">
                                    {{ $urna->shift ?? 'S/T' }}
                                </span>
                            </td>

                            <td class="text-center font-bold whitespace-nowrap" data-order="{{ $urna->start_date }}">
                                {{ \Carbon\Carbon::parse($urna->start_date)->format('d/m/Y') }} <br>
                                <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($urna->start_time)->format('H:i') }}</span>
                            </td>
                            <td class="text-center font-bold whitespace-nowrap" data-order="{{ $urna->closing_date ?? '' }}">
                                @if($urna->closing_date)
                                    {{ \Carbon\Carbon::parse($urna->closing_date)->format('d/m/Y') }} <br>
                                    <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($urna->closing_time)->format('H:i') }}</span>
                                @else
                                    <span class="text-gray-400 italic">Pendiente</span>
                                @endif
                            </td>

                            <td class="text-center font-bold">{{ $urna->created_by_user ?? 'Sistema' }}</td>

                            <td class="text-center">
                                @if(isset($urna->printer) && $urna->printer == 1)
                                    <span class="inline-flex items-center gap-1 bg-purple-100 text-[var(--iee-purple)] border border-purple-300 px-2 py-0.5 rounded text-xs font-bold" title="Impresión de tickets activa">
                                        <i class="bi bi-printer-fill"></i> Sí
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-500 border border-gray-300 px-2 py-0.5 rounded text-xs font-bold" title="Sin impresión de tickets">
                                        No
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                @if($urna->active == 1)
                                    <span class="neo-badge badge-active px-2 py-1 text-xs">Activa</span>
                                @elseif($urna->active == 2)
                                    <span class="neo-badge badge-pending px-2 py-1 text-xs">En Curso</span>
                                @else
                                    <span class="neo-badge badge-inactive px-2 py-1 text-xs">Inactiva</span>
                                @endif
                            </td>

                            <td class="text-center">
                                <div class="flex flex-wrap items-center justify-center gap-1.5 min-w-[110px]">

                                    @if(Auth::user()->fk_user_type == 3)
                                        <i class="bi bi-lock-fill text-gray-400 text-lg" title="Modo Lectura"></i>
                                    @else
                                        @if($urna->active == 1 || $urna->active == 2)
                                            <!-- Botón de Configuración Extra (Planillas) -->
                                            <a href="{{ route('elecciones.configurar', $urna->id) }}" class="neo-btn-sm px-2 py-1" style="border-color: var(--iee-purple); color: var(--iee-purple); box-shadow: 2px 2px 0px var(--iee-purple);" title="Configurar Urna">
                                                <i class="bi bi-gear-fill"></i>
                                            </a>

                                            <!-- BOTÓN DE IMPRESIÓN (ABRE EL MINI-MODAL) -->
                                            <button type="button" class="neo-btn-sm px-2 py-1" title="Imprimir Documentos"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalImpresion"
                                                data-jornada="{{ route('votaciones.jornada.pdf', $urna->id) }}"
                                                data-blanco="{{ route('votaciones.resultados_blanco.pdf', $urna->id) }}"
                                                style="background-color: #f3f4f6; border-color: var(--iee-black); color: var(--iee-black); box-shadow: 2px 2px 0px var(--iee-black);">
                                                <i class="bi bi-printer-fill"></i>
                                            </button>

                                            <!-- Botón Editar con data-printer -->
                                            <button type="button" class="neo-btn-sm btn-edit px-2 py-1" title="Editar Elección"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editarUrnaModal"
                                                data-id="{{ $urna->id }}"
                                                data-institution="{{ $urna->fk_institution }}"
                                                data-academic-level="{{ $urna->fk_academic_levels }}"
                                                data-shift="{{ $urna->fk_shift }}"
                                                data-groups="{{ $urna->groups }}"
                                                data-start-date="{{ $urna->start_date }}"
                                                data-start-time="{{ $urna->start_time }}"
                                                data-printer="{{ $urna->printer ?? 0 }}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <!-- Botón Desactivar -->
                                            <form action="{{ route('elecciones.destroy', $urna->id) }}" method="POST" class="m-0 p-0 form-desactivar" data-tipo="urna">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="neo-btn-sm btn-deactivate px-2 py-1" title="Desactivar">
                                                    <i class="bi bi-power"></i>
                                                </button>
                                            </form>
                                        @else
                                            <!-- ACCIONES PARA ELECCIONES INACTIVAS (CERRADAS) -->

                                            <!-- Nuevo botón: Ver Acta de Resultados -->
                                            <a href="{{ route('votaciones.resultados.pdf', $urna->id) }}" data-pdf-modal data-pdf-title="Acta de Resultados Finales - {{ $urna->folio ?? 'ID '.$urna->id }}" class="neo-btn-sm px-2 py-1" style="background-color: var(--iee-black); border-color: var(--iee-black); color: var(--iee-gold); box-shadow: 2px 2px 0px var(--iee-gold);" title="Ver Acta de Resultados Finales">
                                                <i class="bi bi-file-earmark-pdf-fill"></i>
                                            </a>

                                            @if(Auth::user()->fk_user_type == 2)
                                                <!-- Botón Reactivar -->
                                                <form action="{{ route('elecciones.activar', $urna->id) }}" method="POST" class="m-0 p-0 form-reactivar" data-tipo="urna">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="neo-btn-sm btn-activate px-2 py-1" title="Reactivar">
                                                        <i class="bi bi-power"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <i class="bi bi-ban text-gray-400 text-lg" title="Solo un desarrollador puede reactivar"></i>
                                            @endif
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <!-- ==================== MODALES ==================== -->

    <!-- MODAL REGISTRAR URNA -->
    @if(in_array(Auth::user()->fk_user_type, [1, 2]))
    <div class="modal fade" id="crearUrnaModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content neo-modal">
                <div class="modal-header neo-modal-header">
                    <h5 class="modal-title neo-modal-title">
                        <i class="bi bi-box-seam-fill me-2"></i> Registrar Elección
                    </h5>
                    <button type="button" class="btn-close btn-close-neo" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <form id="formCrearUrna" method="POST" action="{{ route('elecciones.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label neo-label">Institución Educativa / Organismo<span class="text-danger fw-bold">*</span></label>
                                <select name="fk_institution" class="form-select neo-input" required>
                                    <option value="" disabled selected>Seleccione la institución...</option>
                                    @foreach($instituciones as $inst)
                                        <option value="{{ $inst->id }}">{{ $inst->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label neo-label">Nivel Académico<span class="text-danger fw-bold">*</span></label>
                                <select name="fk_academic_levels" class="form-select neo-input" required>
                                    <option value="" disabled selected>Seleccione el nivel...</option>
                                    @foreach($niveles as $nivel)
                                        <option value="{{ $nivel->id }}">{{ $nivel->academic_level }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label neo-label">Turno<span class="text-danger fw-bold">*</span></label>
                                <select name="fk_shift" class="form-select neo-input" required>
                                    <option value="" disabled selected>Seleccione...</option>
                                    @foreach($turnos as $turno)
                                        <option value="{{ $turno->id }}">{{ $turno->shift }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 mb-4">
                                <label class="form-label neo-label">Cantidad de Grupos<span class="text-danger fw-bold">*</span></label>
                                <input class="form-control neo-input" type="number" name="groups" min="1" required placeholder="Ej. 12">
                            </div>

                            <div class="col-12 border-t-2 border-gray-100 pt-3 mb-3">
                                <h6 class="font-montserrat font-bold text-[var(--iee-purple)]"><i class="bi bi-play-circle-fill me-1"></i> Configuración de Jornada</h6>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label neo-label">Fecha de Inicio<span class="text-danger fw-bold">*</span></label>
                                <input class="form-control neo-input" type="date" name="start_date" required>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label neo-label">Hora de Inicio<span class="text-danger fw-bold">*</span></label>
                                <input class="form-control neo-input" type="time" name="start_time" required>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="flex items-center gap-3 cursor-pointer p-3 bg-gray-50 border-2 border-dashed border-gray-300 rounded hover:border-[var(--iee-purple)] transition-colors w-full" for="crear_printer">
                                    <input type="checkbox" name="printer" value="1" id="crear_printer" class="w-5 h-5 accent-[var(--iee-purple)] cursor-pointer">
                                    <span class="font-montserrat font-bold text-gray-800 text-sm select-none">
                                        <i class="bi bi-printer-fill me-1 text-[var(--iee-purple)]"></i> Imprimir ticket por cada voto emitido
                                    </span>
                                </label>
                            </div>
                        </div>

                        <div class="mt-2 pt-3 border-t-2 border-gray-100 text-end">
                            <button type="submit" id="btnCrearUrna" class="neo-btn-submit w-auto">
                                <i class="bi bi-floppy-fill me-2"></i> Confirmar y Generar Folio
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL IMPORTAR ELECCIÓN -->
    <div class="modal fade" id="importarEleccionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content neo-modal">
                <div class="modal-header neo-modal-header" style="background-color: #2563eb; border-color: #2563eb;">
                    <h5 class="modal-title neo-modal-title text-white">
                        <i class="bi bi-filetype-json me-2"></i> Importar Elección
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 text-start bg-pattern">
                    <form action="{{ route('elecciones.importar') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="bg-blue-100 border-2 border-blue-800 text-blue-900 p-3 mb-4 font-bold text-sm shadow-[4px_4px_0px_#1e3a8a]">
                            <i class="bi bi-info-circle-fill me-1"></i>
                            Selecciona un archivo <b>.zip</b> (o <b>.json</b>) exportado previamente. Se clonarán las planillas, miembros e imágenes.
                        </div>

                        <div class="mb-4">
                            <label class="form-label neo-label">Archivo de Respaldo (.ZIP o .JSON) <span class="text-danger fw-bold">*</span></label>
                            <input class="form-control neo-input" type="file" name="archivo_json" accept=".zip,.json" required>
                        </div>

                        <button type="submit" class="neo-btn-submit w-full" style="background-color: #2563eb; border-color: #000; box-shadow: 6px 6px 0px #000;">
                            <i class="bi bi-cloud-arrow-up-fill me-2"></i> Iniciar Importación
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL EDITAR URNA -->
    <div class="modal fade" id="editarUrnaModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content neo-modal">
                <div class="modal-header neo-modal-header" style="background-color: var(--iee-gold); border-color: var(--iee-gold);">
                    <h5 class="modal-title neo-modal-title" style="color: var(--iee-black);">
                        <i class="bi bi-pencil-square me-2"></i> Editar Elección
                    </h5>
                    <button type="button" class="btn-close btn-close-neo" data-bs-dismiss="modal" style="border-color: var(--iee-gold);"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <form id="formEditarUrna" method="POST" action="">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-12 border-b-2 border-gray-100 pb-2 mb-3">
                                <h6 class="font-montserrat font-bold text-[var(--iee-black)]"><i class="bi bi-info-circle-fill me-1"></i> Datos Generales</h6>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label neo-label">Institución Educativa / Organismo<span class="text-danger fw-bold">*</span></label>
                                <select id="edit_institution" name="fk_institution" class="form-select neo-input" required style="border-color: var(--iee-gold);">
                                    @foreach($instituciones as $inst)
                                        <option value="{{ $inst->id }}">{{ $inst->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label neo-label">Nivel Académico<span class="text-danger fw-bold">*</span></label>
                                <select id="edit_academic_level" name="fk_academic_levels" class="form-select neo-input" required style="border-color: var(--iee-gold);">
                                    <option value="" disabled>Seleccione el nivel...</option>
                                    @foreach($niveles as $nivel)
                                        <option value="{{ $nivel->id }}">{{ $nivel->academic_level }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label neo-label">Turno<span class="text-danger fw-bold">*</span></label>
                                <select id="edit_shift" name="fk_shift" class="form-select neo-input" required style="border-color: var(--iee-gold);">
                                    @foreach($turnos as $turno)
                                        <option value="{{ $turno->id }}">{{ $turno->shift }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 mb-4">
                                <label class="form-label neo-label">Cantidad de Grupos<span class="text-danger fw-bold">*</span></label>
                                <input id="edit_groups" class="form-control neo-input" type="number" name="groups" min="1" required style="border-color: var(--iee-gold);">
                            </div>

                            <div class="col-12 border-b-2 border-gray-100 pb-2 mb-3">
                                <h6 class="font-montserrat font-bold text-[var(--iee-black)]"><i class="bi bi-play-circle-fill me-1"></i> Configuración de Jornada</h6>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label neo-label">Fecha de Inicio<span class="text-danger fw-bold">*</span></label>
                                <input id="edit_start_date" class="form-control neo-input" type="date" name="start_date" required style="border-color: var(--iee-gold);">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label neo-label">Hora de Inicio<span class="text-danger fw-bold">*</span></label>
                                <input id="edit_start_time" class="form-control neo-input" type="time" name="start_time" required style="border-color: var(--iee-gold);">
                            </div>

                            <div class="col-12 mb-3">
                                <label class="flex items-center gap-3 cursor-pointer p-3 bg-gray-50 border-2 border-dashed border-gray-300 rounded hover:border-[var(--iee-gold)] transition-colors w-full" for="edit_printer">
                                    <input type="checkbox" name="printer" value="1" id="edit_printer" class="w-5 h-5 accent-[var(--iee-gold)] cursor-pointer">
                                    <span class="font-montserrat font-bold text-gray-800 text-sm select-none">
                                        <i class="bi bi-printer-fill me-1 text-[var(--iee-gold)]"></i> Imprimir ticket por cada voto emitido
                                    </span>
                                </label>
                            </div>

                        </div>

                        <div class="mt-2 pt-3 border-t-2 border-gray-100 text-end">
                            <button type="submit" class="neo-btn-submit w-auto" style="background-color: var(--iee-gold); border-color: var(--iee-gold); color: var(--iee-black); box-shadow: 6px 6px 0px var(--iee-purple);">
                                <i class="bi bi-floppy-fill me-2"></i> Actualizar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- MODAL DE IMPRESIÓN DE DOCUMENTOS -->
    <div class="modal fade" id="modalImpresion" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content neo-modal">
                <div class="modal-header neo-modal-header" style="background-color: #f3f4f6; border-color: var(--iee-black);">
                    <h5 class="modal-title font-montserrat font-black text-[var(--iee-black)]">
                        <i class="bi bi-printer-fill me-2"></i> Documentos
                    </h5>
                    <button type="button" class="btn-close btn-close-neo" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <div class="flex flex-col gap-3">
                        <!-- Botón Acta de Jornada -->
                        <button type="button" id="btn-acta-jornada" class="neo-btn-primary w-full flex items-center justify-center gap-2" style="border-color: var(--iee-purple); color: var(--iee-purple); box-shadow: 4px 4px 0px var(--iee-purple);">
                            <i class="bi bi-file-earmark-text-fill text-xl"></i> Acta de Jornada en Blanco
                        </button>

                        <!-- Botón Resultados en Blanco -->
                        <button type="button" id="btn-resultados-blanco" class="neo-btn-primary w-full flex items-center justify-center gap-2" style="background-color: var(--iee-black); color: white; border-color: var(--iee-black); box-shadow: 4px 4px 0px var(--iee-gold);">
                            <i class="bi bi-file-earmark-bar-graph-fill text-xl text-[var(--iee-gold)]"></i> Acta de Resultados en Blanco
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estilos del buscador de DataTables -->
    <link href="{{ asset('css/dataTables.bootstrap5.min.css') }}" rel="stylesheet">

    <!-- Librerías -->
    <script src="{{ asset('js/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/dataTables.bootstrap5.min.js') }}"></script>

    <!-- Inyección de rutas dinámicas de Blade -->
    <script>
        window.EleccionesConfig = {
            routes: {
                update: "{{ route('elecciones.update', ':id') }}"
            }
        };

        // Buscador / paginación / orden con DataTables
        $(function () {
            $('#tablaElecciones').DataTable({
                pageLength: 10,
                lengthChange: false,
                autoWidth: false,
                order: [[0, 'desc']],
                dom: '<"neo-dt-top"f>rt<"neo-dt-bottom"ip>',
                language: {
                    url: '{{ asset('js/datatables-es.json') }}',
                    search: '',
                    searchPlaceholder: 'Buscar...'
                },
                columnDefs: [
                    { orderable: false, targets: 9 }
                ],
                initComplete: function () {
                    const wrapper = document.getElementById('tablaElecciones_wrapper');
                    const th = document.querySelector('#tablaElecciones thead th');
                    if (!wrapper || !th) return;

                    const esTransparente = (c) => !c || c === 'transparent' || c === 'rgba(0, 0, 0, 0)';
                    let bg = null;

                    for (let el = th; el && el !== document.body; el = el.parentElement) {
                        const c = getComputedStyle(el).backgroundColor;
                        if (!esTransparente(c)) { bg = c; break; }
                    }

                    if (bg) wrapper.style.setProperty('--dt-head-bg', bg);
                    wrapper.style.setProperty('--dt-head-color', getComputedStyle(th).color);
                }
            });
        });

        // Inyectar dinámicamente las rutas al modal de impresión y abrir el visor flotante
        document.addEventListener('DOMContentLoaded', function () {
            const modalImpresion = document.getElementById('modalImpresion');
            const btnJornada = document.getElementById('btn-acta-jornada');
            const btnBlanco = document.getElementById('btn-resultados-blanco');
            let urlJornada = '';
            let urlBlanco = '';

            if (modalImpresion) {
                modalImpresion.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    if (!button) return;
                    urlJornada = button.getAttribute('data-jornada') || '';
                    urlBlanco = button.getAttribute('data-blanco') || '';
                });

                const abrirDocumento = function (url, titulo) {
                    if (!url) return;

                    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                        const instance = bootstrap.Modal.getInstance(modalImpresion) || new bootstrap.Modal(modalImpresion);
                        instance.hide();
                    }

                    setTimeout(function () {
                        if (window.IEEligePDF && typeof window.IEEligePDF.abrir === 'function') {
                            window.IEEligePDF.abrir(url, titulo);
                        } else {
                            window.open(url, '_blank');
                        }
                    }, 150);
                };

                if (btnJornada) {
                    btnJornada.addEventListener('click', function () {
                        abrirDocumento(urlJornada, 'Acta de Jornada en Blanco');
                    });
                }

                if (btnBlanco) {
                    btnBlanco.addEventListener('click', function () {
                        abrirDocumento(urlBlanco, 'Acta de Resultados en Blanco');
                    });
                }
            }
        });
    </script>

    <!-- Script unificado global -->
    <script src="{{ asset('js/app-custom.js') }}"></script>
</x-app-layout>
