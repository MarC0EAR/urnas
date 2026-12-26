<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-light)] bg-pattern py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Encabezado -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-white border-4 border-[var(--iee-black)] flex items-center justify-center shadow-[3px_3px_0px_var(--iee-purple)] rounded-xl">
                        <i class="bi bi-box-arrow-in-down text-2xl text-[var(--iee-purple)]"></i>
                    </div>
                    <h2 class="font-montserrat font-black text-3xl text-[var(--iee-black)] uppercase tracking-wider mb-0" style="text-shadow: 2px 2px 0px var(--iee-gold);">
                        Selección de Elección
                    </h2>
                </div>
            </div>

            <!-- Tabla de Votaciones -->
            <div class="neo-table-container">
                <table class="neo-table">
                    <thead>
                        <tr>
                            <th class="text-center">Folio / ID</th>
                            <th>Institución</th>
                            <th>Dirección</th>
                            <th class="text-center">Turno</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($votaciones as $voto)
                        <tr>
                            <td class="text-center text-gray-500 font-bold">#{{ $voto->id }}</td>
                            <td class="font-bold text-[var(--iee-purple)]">{{ $voto->name }}</td>
                            <td class="text-sm text-gray-600 font-bold min-w-[250px] max-w-xs whitespace-normal break-words">
                                {{ $voto->address }}
                            </td>
                            <td class="text-center">
                                <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded-md border border-gray-300 font-bold text-xs uppercase">
                                    {{ $voto->shift }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if($voto->active == 1)
                                    <span class="neo-badge badge-active whitespace-nowrap inline-block">Activa</span>
                                @elseif($voto->active == 2)
                                    <span class="neo-badge badge-pending whitespace-nowrap inline-block">En Curso</span>
                                @else
                                    <span class="neo-badge badge-closed whitespace-nowrap inline-block">Cerrada</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($voto->active == 1)
                                    <a href="{{ route('votaciones.iniciar', $voto->id) }}" class="inline-flex items-center justify-center gap-2 px-4 py-2 whitespace-nowrap rounded-lg transition-transform hover:-translate-y-1" style="background-color: var(--iee-purple); border: 3px solid var(--iee-black); color: white; box-shadow: 4px 4px 0px var(--iee-black); text-decoration: none;">
                                        <span class="font-montserrat font-black uppercase tracking-widest text-xs">Iniciar Votación</span>
                                        <i class="bi bi-arrow-right-circle-fill text-lg"></i>
                                    </a>
                                @elseif($voto->active == 2)
                                    <a href="{{ route('votaciones.boleta', $voto->id) }}" class="inline-flex items-center justify-center gap-2 px-4 py-2 whitespace-nowrap rounded-lg transition-transform hover:-translate-y-1" style="background-color: var(--iee-purple); border: 3px solid var(--iee-black); color: white; box-shadow: 4px 4px 0px var(--iee-black); text-decoration: none;">
                                        <span class="font-montserrat font-black uppercase tracking-widest text-xs">Continuar Votación</span>
                                        <i class="bi bi-arrow-right-circle-fill text-lg"></i>
                                    </a>
                                @else
                                    <span class="text-gray-400 font-bold text-sm"><i class="bi bi-lock-fill"></i> Cerrada</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-10 text-gray-500 font-bold">
                                <i class="bi bi-inboxes text-3xl block mb-2"></i>
                                No hay urnas registradas en este momento.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            @if($votaciones->hasPages())
                <div class="mt-6 flex justify-end">
                    {{ $votaciones->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>