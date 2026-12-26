<x-guest-layout>
    <div class="min-h-screen bg-[var(--bg-light)] bg-pattern flex flex-col justify-center py-12 sm:px-6 lg:px-8 font-calibri">
        
        <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white border-4 border-[var(--iee-black)] shadow-[4px_4px_0px_var(--iee-gold)] rounded-xl mb-4">
                <i class="bi bi-key-fill text-3xl text-[var(--iee-gold)]" style="-webkit-text-stroke: 1px var(--iee-black);"></i>
            </div>
            <h2 class="font-montserrat font-black text-3xl text-[var(--iee-black)] uppercase tracking-wider" style="text-shadow: 2px 2px 0px var(--iee-purple);">
                Recuperar Acceso
            </h2>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-6 shadow-[8px_8px_0px_var(--iee-black)] border-4 border-[var(--iee-black)] rounded-2xl sm:px-10">

                <div class="mb-6 text-sm font-bold text-gray-600 bg-gray-50 border-2 border-gray-200 p-4 rounded-lg">
                    {{ __('¿Olvidaste tu contraseña? No hay problema. Simplemente indícanos tu dirección de correo electrónico y te enviaremos un enlace para que puedas elegir una nueva.') }}
                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="mb-4 font-bold text-green-600 bg-green-50 p-3 border-2 border-green-600 rounded-lg text-sm text-center">
                        <i class="bi bi-check-circle-fill me-1"></i> {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="form-label neo-label">{{ __('Correo Electrónico') }}</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus 
                               class="form-control neo-input w-full" style="border-color: var(--iee-black);">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600 font-bold text-sm" />
                    </div>

                    <div class="pt-2 border-t-2 border-gray-100 mt-6">
                        <button type="submit" class="neo-btn-submit w-full flex justify-center items-center gap-2 text-lg py-3" style="background-color: var(--iee-gold); border-color: var(--iee-black); color: var(--iee-black); box-shadow: 4px 4px 0px var(--iee-purple);">
                            <i class="bi bi-envelope-paper-fill"></i> {{ __('Enviar Enlace de Recuperación') }} 
                        </button>
                    </div>
                </form>
                
            </div>
            
            <div class="text-center mt-6">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 font-montserrat font-bold text-gray-500 hover:text-[var(--iee-purple)] transition-colors">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>