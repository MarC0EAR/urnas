<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-light)] bg-pattern py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Encabezado -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                <div class="flex items-center gap-4">
                    <a href="{{ route('dashboard') }}" class="neo-btn-sm" style="width: 42px; height: 42px; border-color: var(--iee-purple); color: var(--iee-purple); box-shadow: 3px 3px 0px var(--iee-gold);" title="Volver al Inicio">
                        <i class="bi bi-arrow-left text-xl"></i>
                    </a>
                    <h2 class="font-montserrat font-black text-3xl text-[var(--iee-purple)] uppercase tracking-wider mb-0" style="text-shadow: 2px 2px 0px var(--iee-gold);">
                        <i class="bi bi-building-fill me-2"></i> Instituciones {{ $verInactivos ? 'Inactivas' : 'Activas' }}
                    </h2>
                </div>
                
                <div class="flex gap-3">
                    @if($verInactivos)
                        <a href="{{ route('instituciones.index') }}" class="neo-btn-primary" style="border-color: #2e7d32; color: #2e7d32; box-shadow: 5px 5px 0px #2e7d32;">
                            <i class="bi bi-check-circle-fill me-1"></i> Ver Activas
                        </a>
                    @else
                        <a href="{{ route('instituciones.index', ['estado' => 'inactivos']) }}" class="neo-btn-primary" style="border-color: var(--iee-black); color: var(--iee-black); box-shadow: 5px 5px 0px var(--iee-black);">
                            <i class="bi bi-x-circle-fill me-1"></i> Ver Inactivas
                        </a>
                    @endif

                    @if(in_array(Auth::user()->fk_user_type, [1, 2]))
                        <button type="button" class="neo-btn-primary" data-bs-toggle="modal" data-bs-target="#crearInstitucionModal">
                            <i class="bi bi-plus-lg me-1"></i> Nueva 
                        </button>
                    @endif

                    <a href="{{ route('instituciones.pdf') }}" data-pdf-modal data-pdf-title="Padrón de Instituciones" class="neo-btn-primary" style="border-color: var(--iee-black); color: var(--iee-black); box-shadow: 5px 5px 0px var(--iee-black);">
                        <i class="bi bi-file-earmark-pdf-fill me-1"></i> Exportar PDF
                    </a>
                </div>
            </div>

            <!-- Tabla DataTables -->
            <div class="neo-table-container" id="contenedorInstituciones">
                <table id="tablaInstituciones" class="neo-table text-sm w-100">
                    <thead>
                        <tr>
                            <th class="text-center">Escudo</th>
                            <th>Nombre</th>
                            <th>Dirección Completa</th>
                            <th>Municipio</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($instituciones as $inst)
                        <tr>
                            <td class="text-center">
                                <img src="{{ asset('logos/' . ($inst->shield ?: 'default.png')) }}" 
                                     alt="Escudo" 
                                     style="width: 45px; height: 45px; object-fit: contain; border-radius: 8px; border: 2px solid var(--iee-purple);">
                            </td>
                            <td>{{ $inst->name }}</td>
                            <td>{{ $inst->address }}</td>
                            <td>{{ $inst->municipality->municipality ?? 'N/A' }}</td>
                            <td class="text-center">
                                @if($inst->active == 1)
                                    <span class="neo-badge badge-active">Activo</span>
                                @else
                                    <span class="neo-badge badge-inactive">Inactivo</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="flex items-center justify-center gap-3">
                                    
                                    @if(Auth::user()->fk_user_type == 3)
                                        <i class="bi bi-lock-fill text-gray-400 text-lg" title="Modo Lectura"></i>
                                    @else
                                        @if($inst->active == 1)
                                            <!-- Botón Editar -->
                                            <button type="button" class="neo-btn-sm btn-edit" title="Editar"
                                                data-bs-toggle="modal" data-bs-target="#editarInstitucionModal"
                                                data-id="{{ $inst->id }}" data-name="{{ $inst->name }}" data-address="{{ $inst->address }}"
                                                data-municipality="{{ $inst->fk_municipality }}" data-shield="{{ $inst->shield }}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            
                                            <!-- Botón Desactivar -->
                                            <form action="{{ route('instituciones.destroy', $inst->id) }}" method="POST" class="m-0 p-0 form-desactivar" data-tipo="institución">
                                                @csrf 
                                                @method('DELETE')
                                                <button type="submit" class="neo-btn-sm btn-deactivate" title="Desactivar">
                                                    <i class="bi bi-power"></i>
                                                </button>
                                            </form>
                                        @else
                                            @if(Auth::user()->fk_user_type == 2)
                                                <!-- Botón Reactivar -->
                                                <form action="{{ route('instituciones.activar', $inst->id) }}" method="POST" class="m-0 p-0 form-reactivar" data-tipo="institución">
                                                    @csrf 
                                                    @method('PATCH')
                                                    <button type="submit" class="neo-btn-sm btn-activate" title="Reactivar">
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
                        @empty
                        <tr><td colspan="6" class="text-center py-8 text-gray-500 font-bold">No hay instituciones registradas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- NOTA: Ya no hay div de paginación aquí, DataTables se encarga -->
        </div>
    </div>

    @if(in_array(Auth::user()->fk_user_type, [1, 2]))
    
    <!-- MODAL CREAR -->
    <div class="modal fade" id="crearInstitucionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content neo-modal">
                <div class="modal-header neo-modal-header">
                    <h5 class="modal-title neo-modal-title"><i class="bi bi-building-add me-2"></i> Registrar </h5>
                    <button type="button" class="btn-close btn-close-neo" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <form method="POST" action="{{ route('instituciones.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label neo-label">Nombre <span class="text-danger fw-bold">*</span></label>
                                <input class="form-control neo-input" type="text" name="name" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label neo-label">Dirección Completa <span class="text-danger fw-bold">*</span></label>
                                <input class="form-control neo-input" type="text" name="address" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label neo-label">Municipio <span class="text-danger fw-bold">*</span></label>
                                <select name="fk_municipality" class="form-select neo-input" required>
                                    <option value="" disabled selected>Seleccione...</option>
                                    @foreach($municipios as $mun)
                                        @if($mun->fk_id_state == 1)
                                            <option value="{{ $mun->id }}">{{ $mun->municipality }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="form-label neo-label">Escudo Institucional (Opcional)</label>
                                <input class="form-control neo-input" type="file" name="shield" accept="image/png, image/jpeg, image/jpg">
                            </div>
                        </div>
                        <button type="submit" class="neo-btn-submit"><i class="bi bi-floppy-fill me-2"></i> Guardar </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL EDITAR -->
    <div class="modal fade" id="editarInstitucionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content neo-modal">
                <div class="modal-header neo-modal-header" style="background-color: var(--iee-gold); border-color: var(--iee-gold);">
                    <h5 class="modal-title neo-modal-title" style="color: var(--iee-black);"><i class="bi bi-pencil-square me-2"></i> Editar </h5>
                    <button type="button" class="btn-close btn-close-neo" data-bs-dismiss="modal" style="border-color: var(--iee-gold);"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <form id="formEditarInstitucion" method="POST" action="" enctype="multipart/form-data">
                        @csrf 
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label neo-label">Nombre <span class="text-danger fw-bold">*</span></label>
                                <input id="edit_name" class="form-control neo-input" type="text" name="name" required style="border-color: var(--iee-gold);">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label neo-label">Dirección Completa <span class="text-danger fw-bold">*</span></label>
                                <input id="edit_address" class="form-control neo-input" type="text" name="address" required style="border-color: var(--iee-gold);">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label neo-label">Municipio <span class="text-danger fw-bold">*</span></label>
                                <select id="edit_fk_municipality" name="fk_municipality" class="form-select neo-input" required style="border-color: var(--iee-gold);">
                                    @foreach($municipios as $mun)
                                        @if($mun->fk_id_state == 1)
                                            <option value="{{ $mun->id }}">{{ $mun->municipality }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="form-label neo-label">Actualizar Escudo (Opcional)</label>
                                <input id="edit_shield" class="form-control neo-input" type="file" name="shield" accept="image/png, image/jpeg, image/jpg" style="border-color: var(--iee-gold);">
                                <div class="text-xs mt-1 text-gray-500">Deja este campo vacío si deseas conservar el escudo actual.</div>
                            </div>
                        </div>
                        <button type="submit" class="neo-btn-submit" style="background-color: var(--iee-gold); border-color: var(--iee-gold); color: var(--iee-black); box-shadow: 6px 6px 0px var(--iee-purple);">
                            <i class="bi bi-floppy-fill me-2"></i> Actualizar 
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    @endif 

    <!-- CSS DataTables -->
    <link href="{{ asset('css/dataTables.bootstrap5.min.css') }}" rel="stylesheet">

    <!-- Librería SweetAlert2 y DataTables JS -->
    <script src="{{ asset('js/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/dataTables.bootstrap5.min.js') }}"></script>

    <!-- Inyección de rutas dinámicas de Blade -->
    <script>
        window.InstitucionesConfig = {
            routes: {
                update: "{{ route('instituciones.update', ':id') }}"
            }
        };

        // Buscador / paginación / orden con DataTables
        $(function () {
            $('#tablaInstituciones').DataTable({
                pageLength: 10,
                lengthChange: false,
                autoWidth: false,
                dom: '<"neo-dt-top"f>rt<"neo-dt-bottom"ip>',
                language: {
                    url: '{{ asset('js/datatables-es.json') }}',
                    search: '',
                    searchPlaceholder: 'Buscar...'
                },
                columnDefs: [
                    { orderable: false, targets: 5 } // Desactiva el orden en la columna de Acciones (índice 5)
                ],
                initComplete: function () {
                    const wrapper = document.getElementById('tablaInstituciones_wrapper');
                    const th = document.querySelector('#tablaInstituciones thead th');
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
    </script>

    <!-- Script unificado global -->
    <script src="{{ asset('js/app-custom.js') }}"></script>
</x-app-layout>