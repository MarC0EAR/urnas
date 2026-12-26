<x-guest-layout>
    <div class="min-h-screen bg-[var(--bg-light)] bg-pattern flex flex-col justify-center py-12 sm:px-6 lg:px-8 font-calibri">
        
        <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white border-4 border-[var(--iee-black)] shadow-[4px_4px_0px_var(--iee-purple)] rounded-xl mb-4">
                <i class="bi bi-envelope-check-fill text-3xl text-[var(--iee-purple)]"></i>
            </div>
            <h2 class="font-montserrat font-black text-3xl text-[var(--iee-black)] uppercase tracking-wider" style="text-shadow: 2px 2px 0px var(--iee-gold);">
                Verificar Correo
            </h2>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-6 shadow-[8px_8px_0px_var(--iee-black)] border-4 border-[var(--iee-black)] rounded-2xl sm:px-10">

                <div class="mb-6 text-sm font-bold text-gray-600 bg-gray-50 border-2 border-gray-200 p-4 rounded-lg text-center">
                    {{ __('¡Gracias por registrarte! Antes de comenzar, ¿podrías verificar tu dirección de correo electrónico haciendo clic en el enlace que te acabamos de enviar? Si no lo recibiste, con gusto te enviaremos otro.') }}
                </div>

                @if (session('status') == 'verification-link-sent')
                    <div class="mb-6 font-bold text-green-600 bg-green-50 p-3 border-2 border-green-600 rounded-lg text-sm text-center">
                        <i class="bi bi-check-circle-fill me-1"></i> {{ __('Se ha enviado un nuevo enlace de verificación a la dirección de correo proporcionada.') }}
                    </div>
                @endif

                <div class="mt-4 flex flex-col gap-4">
                    <form method="POST" action="{{ route('verification.send') }}" class="w-full">
                        @csrf
                        <button type="submit" class="neo-btn-submit w-full flex justify-center items-center gap-2 text-lg py-3" style="background-color: var(--iee-purple); border-color: var(--iee-black); box-shadow: 4px 4px 0px var(--iee-gold);">
                            <i class="bi bi-send-fill"></i> {{ __('Reenviar Correo') }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route('logout') }}" class="w-full text-center mt-2 border-t-2 border-gray-100 pt-4">
                        @csrf
                        <button type="submit" class="font-montserrat font-bold text-gray-500 hover:text-red-600 transition-colors uppercase tracking-widest text-sm">
                            <i class="bi bi-box-arrow-right"></i> {{ __('Cerrar Sesión') }}
                        </button>
                    </form>
                </div>
                
            </div>
        </div>
    </div>
</x-guest-layout>