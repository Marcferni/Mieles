<x-head>
</x-head>

<body>

    <nav class="bg-neutral-primary fixed w-full z-20 top-0 start-0 border-default">
        <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">

            <button
                data-collapse-toggle="navbar-dropdown"
                type="button"
                class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-body rounded-base md:hidden hover:bg-neutral-secondary-soft hover:text-heading focus:outline-none focus:ring-2 focus:ring-neutral-tertiary"
                aria-controls="navbar-dropdown"
                aria-expanded="false">

                <span class="sr-only">Open main menu</span>

                <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                        d="M5 7h14M5 12h14M5 17h14" />
                </svg>
            </button>

            <div class="hidden md:flex md:items-center md:gap-6" id="navbar-dropdown">

                <a href="/" class="mr-6">
                    <img
                        src="{{ asset('storage/productos/logo.avif') }}"
                        alt="Logo"
                        class="h-12 w-12 object-cover rounded"
                    >
                </a>

                <ul class="flex flex-col font-medium p-4 md:p-0 mt-4 mr-80 border border-default rounded-base bg-neutral-secondary-soft md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 md:bg-neutral-primary">

                    <li>
                        <a href="{{ route('producto.index') }}"
                            class="{{ request()->routeIs('producto.index') ? 'text-blue-500' : 'text-black' }} block py-2 px-3 rounded md:p-0 rounded">
                            Catálogo
                        </a>
                    </li>

                    @auth
                        @if(auth()->user()->admin)
                        <li>
                            <a href="{{ route('reserva.index') }}"
                                class="{{ request()->routeIs('reserva.index') ? 'text-blue-500' : 'text-black' }} block py-2 px-3 rounded md:p-0 rounded">
                                Reservas
                            </a>
                        </li>
                             <li>
                            <a href="{{ route('usuario.index') }}"
                                class="{{ request()->routeIs('usuario.index') ? 'text-blue-500' : 'text-black' }} block py-2 px-3 rounded md:p-0 rounded">
                                Administracion de usuarios
                            </a>
                        </li>
                        @endif

                        <li>
                            <button id="dropdownNvbarButton"
                                data-dropdown-toggle="dropdownNavbar"
                                class="flex items-center justify-between w-full py-2 px-3 rounded font-medium text-heading md:w-auto md:p-0">

                                Usuario

                                <svg class="w-4 h-4 ms-1.5" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2"
                                        d="m19 9-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Dropdown menu -->
                            <div id="dropdownNavbar"
                                class="z-10 hidden bg-neutral-primary-medium border border-default-medium rounded-base shadow-lg w-44">

                                <ul class="p-2 text-sm text-body font-medium"
                                    aria-labelledby="dropdownNvbarButton">

                                    <li>
                                        <a href="{{ route('usuario.show', auth()->id()) }}"
                                            class="{{ request()->routeIs('usuario.show') ? 'text-blue-500' : 'text-black' }} inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">
                                            datos del usuario
                                        </a>
                                    </li>

                                    <li>
                                        <a href="{{ route('usuario.buys', auth()->id()) }}"
                                            class="{{ request()->routeIs('usuario.buys') ? 'text-blue-500' : 'text-black' }} inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">
                                            mi carrito
                                        </a>
                                    </li>

                                    <li>
                                        <a href="{{ route('usuario.historial', auth()->id()) }}"
                                            class="{{ request()->routeIs('usuario.historial') ? 'text-blue-500' : 'text-black' }} inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">
                                            Historial de compras
                                        </a>
                                    </li>

                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf

                                            <button type="submit"
                                                class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">
                                                Desconectar
                                            </button>
                                        </form>
                                    </li>

                                </ul>
                            </div>
                        </li>

                    @else

                        <li>
                            <button id="dropdownNvbarButton"
                                data-dropdown-toggle="dropdownNavbar"
                                class="flex items-center justify-between w-full py-2 px-3 rounded font-medium text-heading md:w-auto hover:bg-neutral-tertiary md:hover:bg-transparent md:border-0 md:hover:text-fg-brand md:p-0">

                                Usuario

                                <svg class="w-4 h-4 ms-1.5" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2"
                                        d="m19 9-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Dropdown menu -->
                            <div id="dropdownNavbar"
                                class="z-10 hidden bg-neutral-primary-medium border border-default-medium rounded-base shadow-lg w-44">

                                <ul class="p-2 text-sm text-body font-medium"
                                    aria-labelledby="dropdownNvbarButton">

                                    <li>
                                        <a href="{{ route('register') }}"
                                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">
                                            Registrar Usuario
                                        </a>
                                    </li>

                                    <li>
                                        <a href="{{ route('login') }}"
                                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">
                                            Iniciar Sesion
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        </li>

                    @endauth

                </ul>
            </div>
        </div>
    </nav>

    <div class="mt-20">
        {{ $slot }}
    </div>
</body>

<x-footer>
</x-footer>
