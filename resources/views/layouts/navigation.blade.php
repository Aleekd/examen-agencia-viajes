<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('catalogo') }}" class="font-bold text-xl text-gray-800 tracking-wider uppercase">
                        Agencia Viajes
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <!-- Enlace público: Catálogo -->
                    <x-nav-link :href="route('catalogo')" :active="request()->routeIs('catalogo')">
                        {{ __('Catálogo') }}
                    </x-nav-link>

                    @auth
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            {{ __('Inicio') }}
                        </x-nav-link>

                        @if(Auth::user()->role === 'admin')
                            <!-- Enlaces solo para Administrador -->
                            <x-nav-link :href="route('admin.destinos.index')" :active="request()->routeIs('admin.destinos.*')">
                                Destinos
                            </x-nav-link>
                            <x-nav-link :href="route('admin.hospedajes.index')" :active="request()->routeIs('admin.hospedajes.*')">
                                Hospedajes
                            </x-nav-link>
                            <x-nav-link :href="route('admin.transportes.index')" :active="request()->routeIs('admin.transportes.*')">
                                Transportes
                            </x-nav-link>
                            <x-nav-link :href="route('admin.viajes.index')" :active="request()->routeIs('admin.viajes.*')">
                                Paquetes de Viaje
                            </x-nav-link>
                            <x-nav-link :href="route('admin.usuarios.import')" :active="request()->routeIs('admin.usuarios.import')">
                                Carga Masiva
                            </x-nav-link>
                        @else
                            <!-- Enlaces solo para Clientes -->
                            <x-nav-link :href="route('mis-viajes')" :active="request()->routeIs('mis-viajes')">
                                Mis Viajes
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Menú de la derecha (Usuario o Login) -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <!-- Settings Dropdown para usuarios logueados -->
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }} ({{ Auth::user()->role }})</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Mi Perfil') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Cerrar Sesión') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <!-- Enlaces para visitantes (Guest)[cite: 1] -->
                    <div class="space-x-4">
                        <a href="{{ route('login') }}" class="text-sm font-bold text-gray-500 hover:text-black uppercase tracking-widest">Entrar</a>
                        <a href="{{ route('register') }}" class="text-sm font-bold bg-black text-white px-4 py-2 rounded-sm hover:bg-gray-800 uppercase tracking-widest transition">Registrarse</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>