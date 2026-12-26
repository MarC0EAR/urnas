<x-guest-layout>
    <div class="min-h-screen bg-[var(--bg-light)] bg-pattern flex flex-col justify-center py-12 sm:px-6 lg:px-8 font-calibri">
        
        <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white border-4 border-[var(--iee-black)] shadow-[4px_4px_0px_var(--iee-purple)] rounded-xl mb-4">
                <i class="bi bi-person-vcard-fill text-3xl text-[var(--iee-purple)]"></i>
            </div>
            <h2 class="font-montserrat font-black text-3xl text-[var(--iee-black)] uppercase tracking-wider" style="text-shadow: 2px 2px 0px var(--iee-gold);">
                Nuevo Registro
            </h2>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-6 shadow-[8px_8px_0px_var(--iee-black)] border-4 border-[var(--iee-black)] rounded-2xl sm:px-10">

                <form method="POST" action="{{ route('register') }}" class="space-y-6">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name" class="form-label neo-label">{{ __('Nombre Completo') }}</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" 
                               class="form-control neo-input w-full" style="border-color: var(--iee-black);">
                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-600 font-bold text-sm" />
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="form-label neo-label">{{ __('Correo Electrónico') }}</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" 
                               class="form-control neo-input w-full" style="border-color: var(--iee-black);">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600 font-bold text-sm" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="form-label neo-label">{{ __('Contraseña') }}</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password" 
                               class="form-control neo-input w-full" style="border-color: var(--iee-black);">
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600 font-bold text-sm" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="form-label neo-label">{{ __('Confirmar Contraseña') }}</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" 
                               class="form-control neo-input w-full" style="border-color: var(--iee-black);">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-600 font-bold text-sm" />
                    </div>

                    <div class="flex items-center justify-between mt-6 pt-4 border-t-2 border-gray-100">
                        <a class="text-sm font-montserrat font-bold text-[var(--iee-purple)] hover:text-[var(--iee-black)] hover:underline transition-colors" href="{{ route('login') }}">
                            {{ __('¿Ya tienes cuenta?') }}
                        </a>

                        <button type="submit" class="neo-btn-submit w-auto px-6 flex justify-center items-center gap-2 text-lg py-2" style="background-color: var(--iee-purple); border-color: var(--iee-black); box-shadow: 4px 4px 0px var(--iee-gold);">
                            {{ __('Registrar') }} <i class="bi bi-person-plus-fill"></i>
                        </button>
                    </div>
                </form>
                
            </div>
        </div>
    </div>
</x-guest-layout>