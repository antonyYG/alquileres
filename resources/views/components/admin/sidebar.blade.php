@php
    $items = [
        [
            'label' => 'Inicio',
            'href' => route('admin.home'),
            'active' => request()->routeIs('admin.home'),
            'icon' => '<svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 21"><path d="M16.975 11H10V4.025a1 1 0 0 0-1.066-.998 8.5 8.5 0 1 0 9.039 9.039.999.999 0 0 0-1-1.066h.002Z"/><path d="M12.5 0c-.157 0-.311.01-.565.027A1 1 0 0 0 11 1.02V10h8.975a1 1 0 0 0 1-.935c.013-.188.028-.374.028-.565A8.51 8.51 0 0 0 12.5 0Z"/></svg>',
        ],
        [
            'label' => 'Edificios',
            'href' => route('admin.buildings.index'),
            'active' => request()->is('admin/buildings*'),
            'icon' => '<svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M5 21V5l7-3 7 3v16M9 8h.01M15 8h.01M9 12h.01M15 12h.01M10 21v-5h4v5"/></svg>',
        ],
        [
            'label' => 'Espacios comerciales',
            'href' => '#',
            'active' => request()->is('admin/commercial-spaces*'),
            'icon' => '<svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 21V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v16M4 21h16M8 7h2m4 0h2M8 11h2m4 0h2M9 21v-5h6v5"/></svg>',
        ],
        [
            'label' => 'Clientes',
            'href' => route('admin.clients.index'),
            'active' => request()->is('admin/clients*'),
            'icon' => '<svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 21V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v16M4 21h16M8 7h2m4 0h2M8 11h2m4 0h2M9 21v-5h6v5"/></svg>',
        ],
    ];
@endphp

<aside
    id="admin-sidebar"
    class="fixed left-0 top-0 z-40 h-screen w-64 -translate-x-full border-r border-sky-100 bg-white pt-20 transition-transform sm:translate-x-0"
    aria-label="Navegación principal"
>
    <div class="h-full overflow-y-auto bg-white px-3 pb-4">
        <ul class="space-y-2 font-medium">
            @foreach ($items as $item)
                <li>
                    <a
                        href="{{ $item['href'] }}"
                        @if ($item['active']) aria-current="page" @endif
                        class="group flex items-center rounded-lg p-2 transition-colors {{ $item['active'] ? 'bg-sky-100 text-sky-800' : 'text-gray-700 hover:bg-sky-50 hover:text-sky-800' }}"
                    >
                        <span class="{{ $item['active'] ? 'text-sky-700' : 'text-gray-500 group-hover:text-sky-700' }}">
                            {!! $item['icon'] !!}
                        </span>
                        <span class="ms-3">{{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</aside>
