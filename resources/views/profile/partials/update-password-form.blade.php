<section>
    <header class="border-b-2 border-gray-100 pb-4 mb-6">
        <h2 class="text-xl font-montserrat font-black text-[var(--iee-purple)] uppercase tracking-wide">
            {{ __('Actualizar Contraseña') }}
        </h2>

        <p class="mt-1 text-sm font-calibri font-bold text-gray-500">
            {{ __('Asegúrate de que tu cuenta utilice una contraseña larga y aleatoria para mantenerse segura.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <!-- CONTRASEÑA ACTUAL -->
        <div x-data="{ showCurrentPassword: false }">
            <label for="update_password_current_password" class="form-label neo-label">{{ __('Contraseña Actual') }}</label>
            <div class="relative">
                <input id="update_password_current_password" name="current_password" :type="showCurrentPassword ? 'text' : 'password'" class="form-control neo-input w-full" autocomplete="current-password" style="border-color: var(--iee-black); padding-right: 2.5rem;">
                <button type="button" @click="showCurrentPassword = !showCurrentPassword" class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500 hover:text-[var(--iee-purple)] focus:outline-none">
                    <i :class="showCurrentPassword ? 'bi-eye-slash-fill' : 'bi-eye-fill'" class="bi fs-5"></i>
                </button>
            </div>
            @error('current_password', 'updatePassword')
                <div class="text-red-600 font-bold text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- NUEVA CONTRASEÑA -->
        <div x-data="{ showNewPassword: false }">
            <label for="update_password_password" class="form-label neo-label">{{ __('Nueva Contraseña') }}</label>
            <div class="relative">
                <input id="update_password_password" name="password" :type="showNewPassword ? 'text' : 'password'" class="form-control neo-input w-full" autocomplete="new-password" style="border-color: var(--iee-black); padding-right: 2.5rem;">
                <button type="button" @click="showNewPassword = !showNewPassword" class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500 hover:text-[var(--iee-purple)] focus:outline-none">
                    <i :class="showNewPassword ? 'bi-eye-slash-fill' : 'bi-eye-fill'" class="bi fs-5"></i>
                </button>
            </div>
            @error('password', 'updatePassword')
                <div class="text-red-600 font-bold text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- CONFIRMAR NUEVA CONTRASEÑA -->
        <div x-data="{ showConfirmPassword: false }">
            <label for="update_password_password_confirmation" class="form-label neo-label">{{ __('Confirmar Nueva Contraseña') }}</label>
            <div class="relative">
                <input id="update_password_password_confirmation" name="password_confirmation" :type="showConfirmPassword ? 'text' : 'password'" class="form-control neo-input w-full" autocomplete="new-password" style="border-color: var(--iee-black); padding-right: 2.5rem;">
                <button type="button" @click="showConfirmPassword = !showConfirmPassword" class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500 hover:text-[var(--iee-purple)] focus:outline-none">
                    <i :class="showConfirmPassword ? 'bi-eye-slash-fill' : 'bi-eye-fill'" class="bi fs-5"></i>
                </button>
            </div>
            @error('password_confirmation', 'updatePassword')
                <div class="text-red-600 font-bold text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="flex items-center gap-4 pt-4 border-t-2 border-gray-100">
            <button type="submit" class="neo-btn-submit w-auto" style="background-color: var(--iee-purple); border-color: var(--iee-purple); box-shadow: 4px 4px 0px var(--iee-gold);">
                <i class="bi bi-shield-lock-fill me-2"></i> {{ __('Actualizar Contraseña') }}
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="text-sm font-black text-green-600 bg-green-50 px-3 py-1 border-2 border-green-600 rounded-md">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ __('Contraseña Actualizada.') }}
                </p>
            @endif
        </div>
    </form>
</section>