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
                        <i class="bi bi-controller me-2"></i> Consultas {{ $verInactivos ?? false ? 'Inactivas' : 'Activas' }}
                    </h2>
                </div>
                
                <!-- Botones de Acción Derecho -->
                <div class="flex gap-3">
                    @if($verInactivos ?? false)
                        <a href="{{ route('quizzes.index') }}" class="neo-btn-primary" style="border-color: #2e7d32; color: #2e7d32; box-shadow: 5px 5px 0px #2e7d32;">
                            <i class="bi bi-check-circle-fill me-1"></i> Ver Activas
                        </a>
                    @else
                        <a href="{{ route('quizzes.index', ['estado' => 'inactivos']) }}" class="neo-btn-primary" style="border-color: var(--iee-black); color: var(--iee-black); box-shadow: 5px 5px 0px var(--iee-black);">
                            <i class="bi bi-x-circle-fill me-1"></i> Ver Inactivas
                        </a>
                    @endif

                    <!-- Botón Crear Nuevo (Redirige a la vista de creación) -->
                    @if(in_array(Auth::user()->fk_user_type, [1, 2]))
                        <a href="{{ route('quizzes.create') }}" class="neo-btn-primary" style="border-color: var(--iee-purple); color: var(--iee-purple); box-shadow: 5px 5px 0px var(--iee-purple); text-decoration: none;">
                            <i class="bi bi-plus-lg me-1"></i> Nueva 
                        </a>
                    @endif
                </div>
            </div>

            <!-- Tabla de Datos (Estilo Neo-brutalista) -->
            <div class="neo-table-container">
                <table class="neo-table">
                    <thead>
                        <tr>
                            <th class="text-center">Folio</th>
                            <th class="text-left">Consulta / Sondeo</th>
                            <th class="text-left">Ubicación</th>
                            <th class="text-center">Fecha Creación</th>
                            <th class="text-center">Creado por</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($quizzes as $quiz)
                        <tr>
                            <!-- Folio -->
                            <td class="text-center text-gray-500 font-bold font-mono">
                                <span class="bg-yellow-100 text-gray-700 px-2 py-1 rounded-md border border-gray-300 font-bold uppercase shadow-[2px_2px_0px_rgba(0,0,0,0.2)]">
                                    {{ $quiz->folio }}
                                </span>
                            </td>
                            
                            <!-- Título -->
                            <td class="font-bold text-[var(--iee-purple)] uppercase">
                                {{ $quiz->title }}
                            </td>
                            
                            <!-- Ubicación (Institución y Municipio) -->
                            <td class="text-left font-bold text-gray-700">
                                {{ $quiz->institution_name ?? 'Público General' }} <br>
                                <span class="text-sm text-gray-500 font-normal"><i class="bi bi-geo-alt-fill"></i> {{ $quiz->municipality_name ?? 'Todos los Municipios' }}</span>
                            </td>

                            <!-- Fecha -->
                            <td class="text-center font-bold">
                                {{ \Carbon\Carbon::parse($quiz->created_at)->format('d/m/Y') }} <br>
                                <span class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($quiz->created_at)->format('H:i') }}</span>
                            </td>
                            
                            <!-- Creado por -->
                            <td class="text-center font-bold">{{ $quiz->creator_name ?? 'Sistema' }}</td>
                            
                            <!-- Estado -->
                            <td class="text-center">
                                @if($quiz->active == 1)
                                    <span class="neo-badge badge-active">Activa</span>
                                @else
                                    <span class="neo-badge badge-inactive">Inactiva</span>
                                @endif
                            </td>
                            
                           <!-- Acciones -->
<td class="text-center">
    <div class="flex items-center justify-center gap-3">
        
        <!-- Botón Exportar Excel (Visible para todos los que tienen acceso a la tabla) -->
        <a href="{{ route('quizzes.export', $quiz->id) }}" class="neo-btn-sm" style="border-color: #107c41; color: #107c41; box-shadow: 3px 3px 0px #107c41;" title="Exportar Resultados a Excel">
            <i class="bi bi-file-earmark-excel-fill"></i>
        </a>

        @if(Auth::user()->fk_user_type == 3)
            <i class="bi bi-lock-fill text-gray-400 text-lg" title="Modo Lectura"></i>
        @else
            @if($quiz->active == 1)
                <!-- Botón de Configuración (Preguntas) -->
                <a href="{{ route('quizzes.show', $quiz->id) }}" class="neo-btn-sm" style="border-color: var(--iee-purple); color: var(--iee-purple); box-shadow: 3px 3px 0px var(--iee-purple);" title="Configurar Preguntas">
                    <i class="bi bi-gear-fill"></i>
                </a>

                <!-- Botón Editar -->
                <a href="{{ route('quizzes.edit', $quiz->id) }}" class="neo-btn-sm btn-edit" title="Editar Detalles">
                    <i class="bi bi-pencil-square"></i>
                </a>
                
                <!-- Botón Desactivar -->
                <form action="{{ route('quizzes.destroy', $quiz->id) }}" method="POST" class="m-0 p-0 form-desactivar" data-tipo="consulta">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="neo-btn-sm btn-deactivate" title="Desactivar Consulta">
                        <i class="bi bi-power"></i>
                    </button>
                </form>
            @else
                @if(Auth::user()->fk_user_type == 2 || Auth::user()->fk_user_type == 1)
                    <!-- Botón Reactivar -->
                    <form action="{{ route('quizzes.activar', $quiz->id) }}" method="POST" class="m-0 p-0 form-reactivar" data-tipo="consulta">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="neo-btn-sm btn-activate" title="Reactivar Consulta">
                            <i class="bi bi-power"></i>
                        </button>
                    </form>
                @else
                    <i class="bi bi-ban text-gray-400 text-lg" title="Sin permisos"></i>
                @endif
            @endif
        @endif

    </div>
</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-gray-500 font-bold">
                                <i class="bi bi-controller text-3xl block mb-2"></i>
                                No hay consultas registradas en este estado.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- CONTROLES DE PAGINACIÓN (Si en el futuro aplicas ->paginate() en el QuizController) -->
            @if(isset($quizzes) && $quizzes instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="mt-6 flex justify-end">
                    {{ $quizzes->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>