<section class="space-y-6">
    <header class="border-b-2 border-red-100 pb-4 mb-6">
        <h2 class="text-xl font-montserrat font-black text-red-600 uppercase tracking-wide">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ __('Eliminar Cuenta') }}
        </h2>

        <p class="mt-1 text-sm font-calibri font-bold text-gray-700">
            {{ __('Una vez que tu cuenta sea eliminada, todos sus recursos y datos serán borrados permanentemente. Antes de eliminar tu cuenta, descarga cualquier dato que desees conservar.') }}
        </p>
    </header>

    <!-- Botón para abrir modal de Alpine -->
    <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')" type="button" class="neo-btn-primary w-auto" style="background-color: #ef4444; border-color: var(--iee-black); color: white; box-shadow: 4px 4px 0px var(--iee-black);">
        <i class="bi bi-trash-fill me-2"></i> {{ __('Eliminar Cuenta Definitivamente') }}
    </button>

    <!-- Modal de confirmación -->
    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 bg-white border-4 border-red-600 shadow-[8px_8px_0px_var(--iee-black)]">
            @csrf
            @method('delete')

            <h2 class="text-xl font-montserrat font-black text-red-600 uppercase mb-3">
                {{ __('¿Estás seguro de eliminar tu cuenta?') }}
            </h2>

            <p class="mt-1 text-sm font-calibri font-bold text-gray-600 mb-6">
                {{ __('Esta acción es irreversible. Por favor, ingresa tu contraseña para confirmar que deseas eliminar permanentemente tu cuenta y todos sus datos asociados.') }}
            </p>

            <div class="mt-6">
                <label for="password" class="form-label neo-label">{{ __('Contraseña de Confirmación') }}</label>
                <input id="password" name="password" type="password" class="form-control neo-input w-full" placeholder="{{ __('Ingresa tu contraseña') }}" style="border-color: var(--iee-black);">
                
                @error('password', 'userDeletion')
                    <div class="text-red-600 font-bold text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-8 flex justify-end gap-3 pt-4 border-t-2 border-gray-100">
                <button type="button" x-on:click="$dispatch('close')" class="neo-btn-primary w-auto" style="background-color: white; border-color: var(--iee-black); color: var(--iee-black); box-shadow: 3px 3px 0px var(--iee-black);">
                    {{ __('Cancelar') }}
                </button>

                <button type="submit" class="neo-btn-submit w-auto" style="background-color: #ef4444; border-color: var(--iee-black); color: white; box-shadow: 3px 3px 0px var(--iee-black);">
                    <i class="bi bi-trash3-fill me-1"></i> {{ __('Sí, Eliminar Cuenta') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>