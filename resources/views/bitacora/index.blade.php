<x-app-layout>
    <div class="min-h-screen bg-[#fbfbfb] bg-pattern pb-12">
        
        <!-- Cabecera -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pt-8 pb-4">
            <div class="bg-white border-4 border-[#C126B8] rounded-xl p-6 shadow-[6px_6px_0px_#C126B8] flex flex-col md:flex-row items-center justify-between">
                <div>
                    <h2 class="font-montserrat font-black text-2xl text-[#C126B8] uppercase tracking-wider mb-0">
                        <i class="bi bi-journal-text me-2"></i> Bitácora del Sistema
                    </h2>
                    <p class="font-calibri text-gray-600 font-semibold mt-1 mb-0">
                        Auditoría y registro inmutable de movimientos.
                    </p>
                </div>
                <a href="{{ route('dashboard') }}" class="btn btn-dark border-2 border-black shadow-[3px_3px_0px_black] font-bold uppercase mt-3 mt-md-0">
                    <i class="bi bi-arrow-left me-1"></i> Volver al Panel
                </a>
            </div>
        </div>

        <!-- Filtros de Búsqueda -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-4">
            <div class="bg-white border-4 border-black rounded-xl p-6 shadow-[6px_6px_0px_black]">
                <form method="GET" action="{{ route('bitacora.index') }}" class="row g-3 items-end">
                    
                    <div class="col-md-3">
                        <label class="font-bold uppercase text-sm mb-1">Usuario</label>
                        <input type="text" name="usuario" class="form-control border-2 border-black shadow-[2px_2px_0px_black]" value="{{ request('usuario') }}" placeholder="Nombre...">
                    </div>

                    <div class="col-md-2">
                        <label class="font-bold uppercase text-sm mb-1">Acción</label>
                        <select name="accion" class="form-select border-2 border-black shadow-[2px_2px_0px_black]">
                            <option value="">Todas</option>
                            @foreach($acciones as $accion)
                                <option value="{{ $accion->name }}" {{ request('accion') == $accion->name ? 'selected' : '' }}>{{ $accion->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="font-bold uppercase text-sm mb-1">Tabla</label>
                        <select name="tabla" class="form-select border-2 border-black shadow-[2px_2px_0px_black]">
                            <option value="">Todas</option>
                            @foreach($tablas as $tb)
                                <option value="{{ $tb->table_name }}" {{ request('tabla') == $tb->table_name ? 'selected' : '' }}>{{ $tb->table_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="font-bold uppercase text-sm mb-1">Desde</label>
                        <input type="date" name="fecha_inicio" class="form-control border-2 border-black shadow-[2px_2px_0px_black]" value="{{ request('fecha_inicio') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="font-bold uppercase text-sm mb-1">Hasta</label>
                        <input type="date" name="fecha_fin" class="form-control border-2 border-black shadow-[2px_2px_0px_black]" value="{{ request('fecha_fin') }}">
                    </div>

                    <div class="col-md-1 d-flex gap-2">
                        <button type="submit" class="btn btn-warning border-2 border-black shadow-[2px_2px_0px_black] font-bold w-100">
                            <i class="bi bi-search"></i>
                        </button>
                        <a href="{{ route('bitacora.index') }}" class="btn btn-light border-2 border-black shadow-[2px_2px_0px_black] font-bold w-100 text-center" title="Limpiar filtros">
                            <i class="bi bi-eraser-fill"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabla de Registros -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-6">
            <div class="bg-white border-4 border-black rounded-xl overflow-hidden shadow-[6px_6px_0px_black]">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" style="min-width: 1000px;">
                        <thead class="bg-[#C126B8] text-white border-b-4 border-black">
                            <tr>
                                <th class="py-3 px-4 text-center">ID</th>
                                <th class="py-3 px-4">Fecha / Hora</th>
                                <th class="py-3 px-4">Usuario</th>
                                <th class="py-3 px-4">Acción</th>
                                <th class="py-3 px-4">Módulo (Tabla)</th>
                                <th class="py-3 px-4 text-center">IP</th>
                                <th class="py-3 px-4 text-center">Datos</th>
                            </tr>
                        </thead>
                        <tbody class="font-semibold text-gray-800">
                            @forelse ($registros as $reg)
                                <tr class="border-b border-gray-300 align-middle">
                                    <td class="px-4 py-3 text-center">#{{ $reg->id }}</td>
                                    <td class="px-4 py-3">{{ date('d/m/Y H:i', strtotime($reg->created_at)) }}</td>
                                    <td class="px-4 py-3">{{ $reg->user_name ?? 'SISTEMA / INVITADO' }}</td>
                                    <td class="px-4 py-3">
                                        <span class="badge bg-dark border border-black shadow-[1px_1px_0px_black]">{{ $reg->action_name }}</span>
                                    </td>
                                    <td class="px-4 py-3">{{ $reg->table_name ?? '-' }} @if($reg->record_id) (ID: {{ $reg->record_id }}) @endif</td>
                                    <td class="px-4 py-3 text-center text-xs text-muted">{{ $reg->ip_address }}</td>
                                    <td class="px-4 py-3 text-center">
                                        @if($reg->old_values || $reg->new_values)
                                            <!-- Usamos data-attributes para almacenar el JSON de forma segura -->
                                            <button type="button" class="btn btn-sm btn-info border-2 border-black font-bold btn-ver-detalles" 
                                                data-old="{{ $reg->old_values }}" 
                                                data-new="{{ $reg->new_values }}">
                                                <i class="bi bi-eye-fill"></i> Ver
                                            </button>
                                        @else
                                            <span class="text-muted text-sm">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 font-bold text-gray-500">
                                        <i class="bi bi-inbox-fill text-3xl block mb-2"></i>
                                        No se encontraron registros de auditoría.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4">
                {{ $registros->withQueryString()->links() }}
            </div>
        </div>

    </div>

    <!-- Modal para ver el JSON detallado -->
    <div class="modal fade" id="modalDetalles" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-4 border-black rounded-xl shadow-[6px_6px_0px_black]">
                <div class="modal-header bg-[#f4f6f8] border-b-2 border-black">
                    <h5 class="modal-title font-black uppercase text-xl">Detalles del Movimiento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h6 class="font-bold uppercase text-danger mb-2"><i class="bi bi-file-earmark-minus-fill"></i> Valores Anteriores</h6>
                            <pre id="jsonOld" class="bg-gray-100 p-3 rounded border border-gray-300 text-sm overflow-auto" style="max-height: 400px;"></pre>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="font-bold uppercase text-success mb-2"><i class="bi bi-file-earmark-plus-fill"></i> Valores Nuevos</h6>
                            <pre id="jsonNew" class="bg-gray-100 p-3 rounded border border-gray-300 text-sm overflow-auto" style="max-height: 400px;"></pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

   <script src="{{ asset('js/app-custom.js') }}"></script>
</x-app-layout>