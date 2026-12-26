<section>
    <header class="border-b-2 border-gray-100 pb-4 mb-6">
        <h2 class="text-xl font-montserrat font-black text-[var(--iee-purple)] uppercase tracking-wide">
            {{ __('Información del Perfil') }}
        </h2>

        <p class="mt-1 text-sm font-calibri font-bold text-gray-500">
            {{ __("Actualiza la información de tu cuenta y dirección de correo electrónico.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="form-label neo-label">{{ __('Nombre ') }}</label>
            <input id="name" name="name" type="text" class="form-control neo-input w-full" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" style="border-color: var(--iee-black);">
            @error('name')
                <div class="text-red-600 font-bold text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="email" class="form-label neo-label">{{ __('Correo ') }}</label>
            <input id="email" name="email" type="email" class="form-control neo-input w-full" value="{{ old('email', $user->email) }}" required autocomplete="username" style="border-color: var(--iee-black);">
            @error('email')
                <div class="text-red-600 font-bold text-sm mt-1">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 bg-yellow-50 border-2 border-[var(--iee-gold)] p-3 rounded-lg">
                    <p class="text-sm font-bold text-gray-800 mb-0">
                        {{ __('Tu dirección de correo electrónico no está verificada.') }}
                        <button form="send-verification" class="text-[var(--iee-purple)] hover:underline font-black ms-1">
                            {{ __('Haz clic aquí para reenviar el correo.') }}
                        </button>
                    </p>
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-black text-sm text-green-600">
                            {{ __('Se ha enviado un nuevo enlace de verificación a tu correo.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-4 border-t-2 border-gray-100">
            <button type="submit" class="neo-btn-submit w-auto" style="background-color: var(--iee-purple); border-color: var(--iee-purple); box-shadow: 4px 4px 0px var(--iee-gold);">
                <i class="bi bi-floppy-fill me-2"></i> {{ __('Guardar Cambios') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="text-sm font-black text-green-600 bg-green-50 px-3 py-1 border-2 border-green-600 rounded-md">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ __('Guardado exitosamente.') }}
                </p>
            @endif
        </div>
    </form>
</section>