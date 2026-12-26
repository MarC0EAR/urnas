<nav x-data="{ open: false }" class="bg-[var(--bg-light)] border-b-4 border-[var(--iee-purple)] shadow-[0px_4px_0px_var(--iee-gold)] relative z-50">
    <!-- Menú de Navegación Principal -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">           
            
            <!-- Lado Izquierdo (Logo / Título) -->
            <div class="flex items-center gap-4">
                <!-- Icono de caja (Opcional, se oculta en celulares para dar espacio al logo) -->
                <div class="hidden sm:flex w-10 h-10 bg-white border-4 border-[var(--iee-black)] items-center justify-center shadow-[2px_2px_0px_var(--iee-purple)] rounded-lg">
                    
                    <img src="{{ asset('img/logo-iee.png') }}" alt="Logo IEE Aguascalientes" class="h-12 w-auto object-contain">
                </div>
                
                <img src="{{ asset('img/logo-ieelige.png') }}" alt="Logo IEEelige Aguascalientes" class="h-12 w-auto object-contain">
            </div>
            <!-- Menú Desplegable (Lado Derecho - PC) -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <!-- Botón del Usuario -->
                        <button class="inline-flex items-center px-4 py-2 border-4 border-[var(--iee-purple)] text-sm font-black rounded-xl text-[var(--iee-purple)] bg-white hover:bg-[var(--iee-purple)] hover:text-white transition-all duration-150 shadow-[4px_4px_0px_var(--iee-black)] active:translate-x-1 active:translate-y-1 active:shadow-none uppercase tracking-widest font-montserrat group">
                            <i class="bi bi-person-circle me-2 text-lg"></i>
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-2 transition-transform duration-200 group-hover:rotate-180">
                                <svg class="fill-current h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <!-- Contenedor del desplegable -->
                        <div class="border-4 border-[var(--iee-purple)] rounded-lg shadow-[6px_6px_0px_var(--iee-gold)] bg-white overflow-hidden font-bold font-calibri">
                            
                            <!-- Opción 1: Volver al Inicio -->
                            <x-dropdown-link :href="url('/')" class="flex items-center gap-2 hover:bg-gray-100 hover:text-[var(--iee-black)] transition-colors border-b-2 border-gray-100 py-3">
                                <i class="bi bi-house-door-fill text-lg text-[var(--iee-purple)]"></i> {{ __('Volver al Inicio') }}
                            </x-dropdown-link>

                            <!-- Opción 2: Perfil -->
                            <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-2 hover:bg-gray-100 hover:text-[var(--iee-black)] transition-colors border-b-2 border-gray-100 py-3">
                                <i class="bi bi-person-lines-fill text-lg text-[var(--iee-purple)]"></i> {{ __('Perfil') }}
                            </x-dropdown-link>

                            <!-- Opción 3: Cerrar Sesión -->
                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();" 
                                        class="flex items-center gap-2 hover:bg-red-50 hover:text-red-600 transition-colors py-3 text-red-500">
                                    <i class="bi bi-box-arrow-right text-lg"></i> {{ __('Cerrar Sesión') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Botón de Menú Hamburguesa (Celulares) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl border-4 border-[var(--iee-purple)] text-[var(--iee-purple)] bg-white hover:bg-[var(--iee-purple)] hover:text-white transition-all duration-150 shadow-[4px_4px_0px_var(--iee-black)] active:translate-x-1 active:translate-y-1 active:shadow-none focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Menú Desplegable Responsivo (Celulares) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-b-4 border-[var(--iee-purple)]">
        <div class="pt-4 pb-1">
            <div class="px-4 font-montserrat flex items-center gap-3 mb-2">
                <i class="bi bi-person-circle text-3xl text-[var(--iee-purple)]"></i>
                <div>
                    <div class="font-black text-lg text-[var(--iee-purple)] uppercase">{{ Auth::user()->name }}</div>
                    <div class="font-bold text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-4 space-y-1 font-bold border-t-2 border-gray-100 font-calibri">
                
                <!-- Opción 1: Volver al Inicio (Celular) -->
                <x-responsive-nav-link :href="url('/')" class="flex items-center gap-2 text-[var(--iee-purple)] hover:text-white hover:bg-[var(--iee-purple)] transition-colors py-3 border-l-4 border-transparent hover:border-white">
                    <i class="bi bi-house-door-fill text-xl"></i> {{ __('Volver al Inicio') }}
                </x-responsive-nav-link>

                <!-- Opción 2: Perfil (Celular) -->
                <x-responsive-nav-link :href="route('profile.edit')" class="flex items-center gap-2 text-[var(--iee-purple)] hover:text-white hover:bg-[var(--iee-purple)] transition-colors py-3 border-l-4 border-transparent hover:border-white">
                    <i class="bi bi-person-lines-fill text-xl"></i> {{ __('Perfil') }}
                </x-responsive-nav-link>

                <!-- Opción 3: Cerrar Sesión (Celular) -->
                <form method="POST" action="{{ route('logout') }}" class="m-0 border-t border-gray-100">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();" 
                            class="flex items-center gap-2 text-red-600 hover:text-white hover:bg-red-500 transition-colors py-3 border-l-4 border-transparent hover:border-white">
                        <i class="bi bi-box-arrow-right text-xl"></i> {{ __('Cerrar Sesión') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>