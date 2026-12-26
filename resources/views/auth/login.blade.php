<x-guest-layout>
    <!-- Contenedor principal con patrón de fondo -->
    <div class="min-h-screen bg-[var(--bg-light)] bg-pattern flex flex-col justify-center py-12 sm:px-6 lg:px-8 font-calibri">
        
        <!-- Encabezado del Login -->
        <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white border-4 border-[var(--iee-black)] shadow-[4px_4px_0px_var(--iee-purple)] rounded-xl mb-4">
                <i class="bi bi-shield-lock-fill text-3xl text-[var(--iee-purple)]"></i>
            </div>
            <h2 class="font-montserrat font-black text-3xl text-[var(--iee-black)] uppercase tracking-wider" style="text-shadow: 2px 2px 0px var(--iee-gold);">
                Inicio de Sesión
            </h2>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <!-- Tarjeta Neo-Brutalista -->
            <div class="bg-white py-8 px-6 shadow-[8px_8px_0px_var(--iee-black)] border-4 border-[var(--iee-black)] rounded-2xl sm:px-10">

                <!-- Session Status -->
                @if (session('status'))
                    <div class="mb-4 font-bold text-green-600 bg-green-50 p-3 border-2 border-green-600 rounded-lg text-sm text-center">
                        <i class="bi bi-check-circle-fill me-1"></i> {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    
                    <!-- Campo Oculto para redirección (si vienes desde la vista pública) -->
                    <input type="hidden" name="destino" id="destino" value="dashboard">

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="form-label neo-label">{{ __('Correo') }}</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                               class="form-control neo-input w-full" style="border-color: var(--iee-black);">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600 font-bold text-sm" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="form-label neo-label">{{ __('Contraseña') }}</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password" 
                               class="form-control neo-input w-full" style="border-color: var(--iee-black);">
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600 font-bold text-sm" />
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <!-- Cambiamos el contenedor para que sea flex-col en celulares y flex-row en PC, añadiendo un gap -->
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-4">
                        <div class="flex items-center w-full sm:w-auto">
                            <input id="remember_me" type="checkbox" name="remember" 
                                   class="w-5 h-5 border-2 border-[var(--iee-black)] text-[var(--iee-purple)] focus:ring-[var(--iee-purple)] rounded cursor-pointer">
                            <label for="remember_me" class="ms-2 block text-sm font-bold text-gray-700 cursor-pointer">
                                {{ __('Recordarme') }}
                            </label>
                        </div>

                        @if (Route::has('password.request'))
                            <div class="text-sm font-montserrat font-bold w-full sm:w-auto text-left sm:text-right">
                                <a href="{{ route('password.request') }}" class="text-[var(--iee-purple)] hover:text-[var(--iee-black)] hover:underline transition-colors">
                                    {{ __('¿Olvidaste tu contraseña?') }}
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2 border-t-2 border-gray-100 mt-6">
                        <button type="submit" class="neo-btn-submit w-full flex justify-center items-center gap-2 text-lg py-3" style="background-color: var(--iee-purple); border-color: var(--iee-black); box-shadow: 4px 4px 0px var(--iee-gold);">
                            {{ __('Ingresar') }} <i class="bi bi-box-arrow-in-right text-xl"></i>
                        </button>
                    </div>
                </form>
                
            </div>
            
            <!-- Botón de regreso público -->
            <div class="text-center mt-6">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 font-montserrat font-bold text-gray-500 hover:text-[var(--iee-purple)] transition-colors">
                    <i class="bi bi-arrow-left"></i> Volver a la pantalla principal
                </a>
            </div>
            
        </div>
    </div>
</x-guest-layout>