<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-light)] bg-pattern py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Encabezado -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                <div class="flex items-center gap-4">
                    <a href="{{ route('dashboard') }}" class="neo-btn-sm flex items-center justify-center" style="width: 42px; height: 42px; border-color: var(--iee-purple); color: var(--iee-purple); box-shadow: 3px 3px 0px var(--iee-gold); background-color: white;" title="Volver al Inicio">
                        <i class="bi bi-arrow-left text-xl"></i>
                    </a>
                    <h2 class="font-montserrat font-black text-3xl text-[var(--iee-purple)] uppercase tracking-wider mb-0" style="text-shadow: 2px 2px 0px var(--iee-gold);">
                        <i class="bi bi-person-circle me-2"></i> Mi Perfil
                    </h2>
                </div>
            </div>

            <!-- Contenedores de Formularios -->
            <div class="space-y-8">
                
                <!-- Actualizar Información -->
                <div class="bg-white border-4 border-[var(--iee-black)] rounded-xl p-6 sm:p-8 shadow-[8px_8px_0px_var(--iee-purple)]">
                    <div class="max-w-2xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <!-- Actualizar Contraseña -->
                <div class="bg-white border-4 border-[var(--iee-black)] rounded-xl p-6 sm:p-8 shadow-[8px_8px_0px_var(--iee-gold)]">
                    <div class="max-w-2xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                

            </div>
        </div>
    </div>
</x-app-layout>