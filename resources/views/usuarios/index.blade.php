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
                        <i class="bi bi-people-fill me-2"></i> Usuarios {{ $verInactivos ? 'Inactivos' : 'Activos' }}
                    </h2>
                </div>
                
                <!-- Botones de Acción Derecho -->
                <div class="flex gap-3">
                    @if($verInactivos)
                        <a href="{{ route('usuarios.index') }}" class="neo-btn-primary" style="border-color: #2e7d32; color: #2e7d32; box-shadow: 5px 5px 0px #2e7d32;">
                            <i class="bi bi-person-check-fill me-1"></i> Ver Activos
                        </a>
                    @else
                        <a href="{{ route('usuarios.index', ['estado' => 'inactivos']) }}" class="neo-btn-primary" style="border-color: var(--iee-black); color: var(--iee-black); box-shadow: 5px 5px 0px var(--iee-black);">
                            <i class="bi bi-person-x-fill me-1"></i> Ver Inactivos
                        </a>
                    @endif

                    @if(in_array(Auth::user()->fk_user_type, [1, 2]))
                        <button type="button" class="neo-btn-primary" data-bs-toggle="modal" data-bs-target="#crearUsuarioModal">
                            <i class="bi bi-plus-lg me-1"></i> Nuevo
                        </button>
                    @endif
                </div>
            </div>

            <!-- Tabla de Datos -->
            <div class="neo-table-container">
                <table class="neo-table">
                    <thead>
                        <tr>
                            <th class="text-center">ID</th>
                            <th class="text-left">Nombre</th>
                            <th class="text-left">Email</th>
                            <th class="text-center">Tipo de Perfil</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($usuarios as $user)
                        <tr>
                            <td class="text-center text-gray-500">#{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td class="text-center text-[var(--iee-purple)]">
                                <i class="bi bi-person-badge me-1"></i> 
                                {{ $user->rol->user_type ?? 'Sin Asignar' }}
                            </td>
                            <td class="text-center">
                                @if($user->active == 1)
                                    <span class="neo-badge badge-active">Activo</span>
                                @else
                                    <span class="neo-badge badge-inactive">Inactivo</span>
                                @endif
                            </td>
                            <!-- Botones de Acción -->
                            <td class="text-center">
                                <div class="flex items-center justify-center gap-3">
                                    @php
                                        
                                        $currentUser = Auth::user();
                                        $canEdit = false;
                                        
                                        if ($currentUser->fk_user_type == 2) {
                                            $canEdit = true; 
                                        } elseif ($currentUser->fk_user_type == 1) {
                                            if ($user->id == $currentUser->id || $user->fk_user_type == 3) {
                                                $canEdit = true; 
                                            }
                                        }
                                    @endphp

                                    @if($currentUser->fk_user_type == 3)
                                        <i class="bi bi-lock-fill text-gray-400 text-lg" title="Modo Lectura"></i>
                                    @else
                                        @if($user->active == 1)
                                            @if(!$canEdit)
                                                <i class="bi bi-shield-lock-fill text-[var(--iee-purple)] text-lg" title="Perfil protegido contra edición"></i>
                                            @else
                                                <button type="button" class="neo-btn-sm btn-edit" title="Editar"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editarUsuarioModal"
                                                    data-id="{{ $user->id }}"
                                                    data-name="{{ $user->name }}"
                                                    data-email="{{ $user->email }}"
                                                    data-type="{{ $user->fk_user_type }}">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                                
                                                <button type="button" 
                                                        class="neo-btn-sm btn-deactivate" 
                                                        title="Desactivar"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#desactivarUsuarioModal"
                                                        data-id="{{ $user->id }}"
                                                        data-name="{{ $user->name }}">
                                                    <i class="bi bi-power"></i>
                                                </button>
                                            @endif
                                        @else
                                            @if($currentUser->fk_user_type == 2)
                                                <!-- BOTÓN REACTIVAR -->
                                                <form action="{{ route('usuarios.activar', $user->id) }}" method="POST" class="m-0 p-0 form-reactivar" data-tipo="usuario">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="neo-btn-sm btn-activate" title="Reactivar">
                                                        <i class="bi bi-power"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <i class="bi bi-ban text-gray-400 text-lg" title="Solo Sistemas puede reactivar"></i>
                                            @endif
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-gray-500 font-bold">
                                <i class="bi bi-inbox-fill text-3xl block mb-2"></i>
                                No hay usuarios registrados en el sistema.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- CONTROLES DE PAGINACIÓN -->
            <div class="mt-6 flex justify-end">
                {{ $usuarios->withQueryString()->links() }}
            </div>

        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODALES                                    -->
    <!-- ========================================== -->
    @if(in_array(Auth::user()->fk_user_type, [1, 2]))

    <!-- MODAL PARA CREAR NUEVO USUARIO -->
    <div class="modal fade" id="crearUsuarioModal" tabindex="-1" aria-labelledby="crearUsuarioModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content neo-modal">
                <div class="modal-header neo-modal-header">
                    <h5 class="modal-title neo-modal-title" id="crearUsuarioModalLabel">
                        <i class="bi bi-person-plus-fill me-2"></i> Registrar 
                    </h5>
                    <button type="button" class="btn-close btn-close-neo" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    
                    <form method="POST" action="{{ route('usuarios.store') }}">
                        @csrf
                        <div class="mb-4">
                            <label for="name" class="form-label neo-label">Nombre Completo <span class="text-red-500 text-lg font-bold">*</span></label>
                            <input id="name" class="form-control neo-input" type="text" name="name" value="{{ old('_method') !== 'PUT' && old('_method') !== 'DELETE' ? old('name') : '' }}" required autofocus placeholder="Ej. Juan Pérez">
                        </div>
                        <div class="mb-4">
                            <label for="email" class="form-label neo-label">Correo Electrónico <span class="text-red-500 text-lg font-bold">*</span></label>
                            <input id="email" class="form-control neo-input" type="email" name="email" value="{{ old('_method') !== 'PUT' && old('_method') !== 'DELETE' ? old('email') : '' }}" required placeholder="ejemplo@ieeags.mx">
                            
                            @if(old('_method') !== 'PUT' && old('_method') !== 'DELETE')
                                @error('email')
                                    <span class="text-red-600 font-bold text-sm mt-1 block error-msg"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</span>
                                @enderror
                            @endif
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label neo-label">Tipo de Perfil <span class="text-red-500 text-lg font-bold">*</span></label>
                            <select name="fk_user_type" class="form-select neo-input" required>
                                <option value="" disabled {{ old('_method') !== 'PUT' && old('_method') !== 'DELETE' && old('fk_user_type') ? '' : 'selected' }}>Seleccione un rol...</option>
                                <option value="1" {{ old('_method') !== 'PUT' && old('_method') !== 'DELETE' && old('fk_user_type') == '1' ? 'selected' : '' }}>Administrador</option>
                                @if(Auth::user()->fk_user_type == 2)
                                    <option value="2" {{ old('_method') !== 'PUT' && old('_method') !== 'DELETE' && old('fk_user_type') == '2' ? 'selected' : '' }}>Sistemas</option>
                                @endif
                                <option value="3" {{ old('_method') !== 'PUT' && old('_method') !== 'DELETE' && old('fk_user_type') == '3' ? 'selected' : '' }}>Votante</option>
                            </select>
                        </div>
                        
                        <!-- CONTRASEÑA NUEVO USUARIO -->
                        <div class="mb-4" x-data="{ showPassword: false }">
                            <label for="password" class="form-label neo-label">Contraseña <span class="text-red-500 text-lg font-bold">*</span></label>
                            <div class="position-relative">
                                <input id="password" class="form-control neo-input {{ $errors->has('password') && old('_method') !== 'PUT' && old('_method') !== 'DELETE' ? 'border-red-500 input-error' : '' }}" :type="showPassword ? 'text' : 'password'" name="password" required style="padding-right: 2.5rem;">
                                <button type="button" @click="showPassword = !showPassword" class="btn position-absolute top-50 end-0 translate-middle-y border-0 shadow-none text-muted" style="z-index: 10;">
                                    <i :class="showPassword ? 'bi-eye-slash-fill' : 'bi-eye-fill'" class="bi fs-5"></i>
                                </button>
                            </div>
                        </div>

                        <!-- CONFIRMAR CONTRASEÑA NUEVO USUARIO -->
                        <div class="mb-4" x-data="{ showPasswordConfirm: false }">
                            <label for="password_confirmation" class="form-label neo-label">Confirmar Contraseña <span class="text-red-500 text-lg font-bold">*</span></label>
                            <div class="position-relative">
                                <input id="password_confirmation" class="form-control neo-input {{ $errors->has('password') && old('_method') !== 'PUT' && old('_method') !== 'DELETE' ? 'border-red-500 bg-red-50 input-error' : '' }}" :type="showPasswordConfirm ? 'text' : 'password'" name="password_confirmation" required style="padding-right: 2.5rem;">
                                <button type="button" @click="showPasswordConfirm = !showPasswordConfirm" class="btn position-absolute top-50 end-0 translate-middle-y border-0 shadow-none text-muted" style="z-index: 10;">
                                    <i :class="showPasswordConfirm ? 'bi-eye-slash-fill' : 'bi-eye-fill'" class="bi fs-5"></i>
                                </button>
                            </div>
                            
                            @if(old('_method') !== 'PUT' && old('_method') !== 'DELETE')
                                @error('password')
                                    <span class="text-red-600 font-bold text-sm mt-2 block bg-red-100 p-2 rounded border-l-4 border-red-500 error-msg">
                                        <i class="bi bi-exclamation-circle-fill"></i> Las contraseñas no coinciden o no cumplen con los requisitos.
                                    </span>
                                @enderror
                            @endif
                        </div>
                        
                        <div class="mt-4 pt-2 border-t-2 border-gray-100">
                            <button type="submit" class="neo-btn-submit">
                                <i class="bi bi-floppy-fill me-2"></i> Guardar 
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- MODAL PARA EDITAR USUARIO -->
    <div class="modal fade" id="editarUsuarioModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content neo-modal">
                <div class="modal-header neo-modal-header" style="background-color: var(--iee-gold); border-color: var(--iee-gold);">
                    <h5 class="modal-title neo-modal-title" style="color: var(--iee-black);">
                        <i class="bi bi-pencil-square me-2"></i> Editar 
                    </h5>
                    <button type="button" class="btn-close btn-close-neo" data-bs-dismiss="modal" aria-label="Close" style="border-color: var(--iee-gold);"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    
                    <form id="formEditarUsuario" method="POST" action="">
                        @csrf
                        @method('PUT')
                        
                        <input type="hidden" name="user_id" id="edit_user_id">

                        <div class="mb-4">
                            <label class="form-label neo-label">Nombre Completo <span class="text-red-500 text-lg font-bold">*</span></label>
                            <input id="edit_name" class="form-control neo-input" type="text" name="name" required style="border-color: var(--iee-gold);">
                        </div>
                        <div class="mb-4">
                            <label class="form-label neo-label">Correo Electrónico <span class="text-red-500 text-lg font-bold">*</span></label>
                            <input id="edit_email" class="form-control neo-input" type="email" name="email" required style="border-color: var(--iee-gold);">
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label neo-label">Tipo de Perfil <span class="text-red-500 text-lg font-bold">*</span></label>
                            <select name="fk_user_type" id="edit_fk_user_type" class="form-select neo-input" required style="border-color: var(--iee-gold);">
                                <option value="" disabled>Seleccione un rol...</option>
                                <option value="1">Administrador</option>
                                @if(Auth::user()->fk_user_type == 2)
                                    <option value="2">Sistemas</option>
                                @endif
                                <option value="3">Votante</option>
                            </select>
                        </div>
                        
                        @if(in_array(Auth::user()->fk_user_type, [1, 2]))
                            <!-- CONTRASEÑA EDITAR USUARIO -->
                            <div class="mb-4" x-data="{ showPassword: false }">
                                <label class="form-label neo-label">Nueva Contraseña <span class="text-xs text-gray-400 lowercase">(Opcional)</span></label>
                                <div class="position-relative">
                                    <input class="form-control neo-input {{ $errors->has('password') && old('_method') == 'PUT' ? 'border-red-500 input-error' : '' }}" :type="showPassword ? 'text' : 'password'" name="password" placeholder="Dejar en blanco para conservar la actual" style="border-color: var(--iee-gold); padding-right: 2.5rem;">
                                    <button type="button" @click="showPassword = !showPassword" class="btn position-absolute top-50 end-0 translate-middle-y border-0 shadow-none text-muted" style="z-index: 10;">
                                        <i :class="showPassword ? 'bi-eye-slash-fill' : 'bi-eye-fill'" class="bi fs-5"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- CONFIRMAR CONTRASEÑA EDITAR USUARIO -->
                            <div class="mb-4" x-data="{ showPasswordConfirm: false }">
                                <label class="form-label neo-label">Confirmar Nueva Contraseña</label>
                                <div class="position-relative">
                                    <input class="form-control neo-input {{ $errors->has('password') && old('_method') == 'PUT' ? 'border-red-500 bg-red-50 input-error' : '' }}" :type="showPasswordConfirm ? 'text' : 'password'" name="password_confirmation" style="border-color: var(--iee-gold); padding-right: 2.5rem;">
                                    <button type="button" @click="showPasswordConfirm = !showPasswordConfirm" class="btn position-absolute top-50 end-0 translate-middle-y border-0 shadow-none text-muted" style="z-index: 10;">
                                        <i :class="showPasswordConfirm ? 'bi-eye-slash-fill' : 'bi-eye-fill'" class="bi fs-5"></i>
                                    </button>
                                </div>
                                
                                @if(old('_method') == 'PUT')
                                    @error('password')
                                        <span class="text-red-600 font-bold text-sm mt-2 block bg-red-100 p-2 rounded border-l-4 border-red-500 error-msg">
                                            <i class="bi bi-exclamation-circle-fill"></i> Las contraseñas no coinciden.
                                        </span>
                                    @enderror
                                @endif
                            </div>
                        @else
                            <div class="mb-4 p-3 bg-gray-50 border-2 border-gray-200 rounded-lg text-gray-500 text-sm font-bold">
                                <i class="bi bi-shield-lock-fill me-2"></i> No tienes permisos para modificar contraseñas en este nivel.
                            </div>
                        @endif
                        
                        <div class="mt-4 pt-2 border-t-2 border-gray-100">
                            <button type="submit" class="neo-btn-submit" style="background-color: var(--iee-gold); border-color: var(--iee-gold); color: var(--iee-black); box-shadow: 6px 6px 0px var(--iee-purple);">
                                <i class="bi bi-floppy-fill me-2"></i> Actualizar 
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL PARA DESACTIVAR USUARIO (Motivo / Description) -->
    <div class="modal fade" id="desactivarUsuarioModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content neo-modal" style="border-color: #dc2626; box-shadow: 10px 10px 0px var(--iee-black);">
                <div class="modal-header neo-modal-header" style="background-color: #dc2626; border-color: #dc2626;">
                    <h5 class="modal-title neo-modal-title text-white">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Desactivar Usuario 
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <form id="formDesactivarUsuario" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="user_id" id="desactivar_user_id" value="{{ old('_method') === 'DELETE' ? old('user_id') : '' }}">
                        <p class="font-bold text-gray-700 mb-2">
                            ¿Estás seguro de que deseas desactivar al usuario <span id="desactivar_usuario_nombre" class="text-red-600 font-black"></span>?
                        </p>
                        <p class="text-xs text-gray-500 mb-4 font-bold">
                            Esta acción impedirá que el usuario inicie sesión en el sistema. Debe registrar el motivo para auditoría.
                        </p>

                        <div class="mb-4">
                            <label for="desactivar_description" class="form-label neo-label">Motivo de Desactivación <span class="text-red-500 text-lg font-bold">*</span></label>
                            
                           <textarea id="desactivar_description" 
                                name="description" 
                                rows="3" 
                                required 
                                placeholder="Ej. Baja administrativa por término de contrato..." 
                                class="form-control neo-input {{ $errors->has('description') ? 'border-red-500 input-error' : '' }}"
                                style="border-color: var(--iee-black);">{{ old('_method') === 'DELETE' ? old('description') : '' }}</textarea>
                            @if(old('_method') === 'DELETE')
                                @error('description')
                                    <span class="text-red-600 font-bold text-sm mt-1 block error-msg">
                                        <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                                    </span>
                                @enderror
                            @endif
                        </div>

                        <div class="flex gap-3 pt-2 border-t-2 border-gray-100">
                            <button type="button" class="w-1/3 py-2 bg-gray-200 border-2 border-dark font-black uppercase text-xs rounded hover:bg-gray-300" data-bs-dismiss="modal">
                                Cancelar
                            </button>
                            <button type="submit" class="w-2/3 py-2 bg-red-600 text-white border-2 border-dark font-black uppercase text-xs rounded shadow-[3px_3px_0px_#000] hover:bg-red-700 transition-all">
                                <i class="bi bi-power me-1"></i> Confirmar Desactivación
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <script>
        window.UsuariosConfig = {
            routes: {
                update: "{{ route('usuarios.update', ':id') }}",
                destroy: "{{ route('usuarios.destroy', ':id') }}"
            },
            hasErrors: {{ $errors->any() ? 'true' : 'false' }},
            oldMethod: "{{ old('_method') }}",
            oldData: {
                user_id: "{{ old('user_id') }}", // <-- Este campo es clave
                name: "{{ old('name') }}",
                email: "{{ old('email') }}",
                fk_user_type: "{{ old('fk_user_type') }}"
            }
        };
    </script>
    <script src="{{ asset('js/app-custom.js') }}"></script>
</x-app-layout>