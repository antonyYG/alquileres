<nav class="fixed top-0 z-50 w-full border-b border-gray-200 bg-white">
    <div class="px-3 py-3 lg:px-5 lg:pl-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center justify-start rtl:justify-end">
                <button
                    data-drawer-target="admin-sidebar"
                    data-drawer-toggle="admin-sidebar"
                    aria-controls="admin-sidebar"
                    aria-expanded="false"
                    type="button"
                    class="inline-flex items-center rounded-lg p-2 text-sm text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-sky-200 sm:hidden"
                >
                    <span class="sr-only">Abrir menú de navegación</span>
                    <svg class="h-6 w-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z" />
                    </svg>
                </button>

                <a href="{{ url('/') }}" class="ms-2 flex items-center md:me-24">
                    <span class="self-center whitespace-nowrap text-xl font-semibold text-gray-900 sm:text-2xl">Alquileres</span>
                </a>
            </div>

            @auth
                <div class="relative flex items-center">
                    <button
                        id="admin-user-menu-button"
                        type="button"
                        class="flex rounded-full bg-white text-sm ring-1 ring-gray-200 focus:ring-4 focus:ring-sky-200"
                        aria-expanded="false"
                        aria-controls="admin-user-menu"
                        aria-haspopup="true"
                    >
                        <span class="sr-only">Abrir menú de {{ auth()->user()->name }}</span>
                        <img
                            class="h-8 w-8 rounded-full"
                            src="https://ui-avatars.com/api/?name={{ rawurlencode(auth()->user()->name) }}&color=7F9CF5&background=EBF4FF"
                            alt="Avatar de {{ auth()->user()->name }}"
                        >
                    </button>

                    <div id="admin-user-menu" class="absolute right-0 top-full z-50 my-4 hidden w-56 list-none divide-y divide-gray-100 rounded-lg border border-gray-100 bg-white text-base shadow-lg" role="menu" aria-labelledby="admin-user-menu-button">
                        <div class="px-4 py-3" role="none">
                            <p class="text-sm font-medium text-gray-900" role="none">{{ auth()->user()->name }}</p>
                            <p class="truncate text-sm text-gray-500" role="none">{{ auth()->user()->email }}</p>
                        </div>
                        <div class="py-1">
                            <span class="block px-4 py-2 text-sm text-gray-600">Sesión autenticada</span>
                        </div>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</nav>
