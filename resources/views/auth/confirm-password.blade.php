<x-guest-layout>
    <div class="min-h-screen bg-[var(--bg-light)] bg-pattern flex flex-col justify-center py-12 sm:px-6 lg:px-8 font-calibri">
        
        <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white border-4 border-[var(--iee-black)] shadow-[4px_4px_0px_var(--iee-gold)] rounded-xl mb-4">
                <i class="bi bi-shield-exclamation text-3xl text-[var(--iee-gold)]" style="-webkit-text-stroke: 1px var(--iee-black);"></i>
            </div>
            <h2 class="font-montserrat font-black text-3xl text-[var(--iee-black)] uppercase tracking-wider" style="text-shadow: 2px 2px 0px var(--iee-purple);">
                Zona Segura
            </h2>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-6 shadow-[8px_8px_0px_var(--iee-black)] border-4 border-[var(--iee-black)] rounded-2xl sm:px-10">

                <div class="mb-6 text-sm font-bold text-gray-600 bg-gray-50 border-2 border-gray-200 p-4 rounded-lg text-center">
                    <i class="bi bi-info-circle-fill text-[var(--iee-purple)] me-1"></i> {{ __('Esta es un área segura de la aplicación. Por favor, confirma tu contraseña antes de continuar.') }}
                </div>

                <form method="POST" action="{{ route('password.confirm') }}" class="space-y-6">
                    @csrf

                    <!-- Password -->
                    <div>
                        <label for="password" class="form-label neo-label">{{ __('Contraseña') }}</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password" 
                               class="form-control neo-input w-full" style="border-color: var(--iee-black);">
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600 font-bold text-sm" />
                    </div>

                    <div class="pt-2 border-t-2 border-gray-100 mt-6">
                        <button type="submit" class="neo-btn-submit w-full flex justify-center items-center gap-2 text-lg py-3" style="background-color: var(--iee-purple); border-color: var(--iee-black); box-shadow: 4px 4px 0px var(--iee-gold);">
                            <i class="bi bi-check2-circle"></i> {{ __('Confirmar') }}
                        </button>
                    </div>
                </form>
                
            </div>
        </div>
    </div>
</x-guest-layout>