@php
    $items = [
        [
            'label' => 'Inicio',
            'href' => route('admin.home'),
            'active' => request()->routeIs('admin.home'),
            'icon' => '<i class="fa-solid fa-gauge-high"></i>',
        ],
        [
            'label' => 'Edificios',
            'href' => route('admin.buildings.index'),
            'active' => request()->is('admin/buildings*'),
            'icon' => '<i class="fa-solid fa-building"></i>',
        ],
        [
            'label' => 'Espacios comerciales',
            'href' => '#',
            'active' => request()->is('admin/commercial-spaces*'),
            'icon' => '<i class="fa-solid fa-warehouse"></i>',
        ],
        [
            'label' => 'Clientes',
            'href' => route('admin.clients.index'),
            'active' => request()->is('admin/clients*'),
            'icon' => '<i class="fa-solid fa-users"></i>',
        ],
        [
            'label' => 'Contratos',
            'href' => route('admin.contracts.index'),
            'active' => request()->is('admin/contracts*'),
            'icon' => '<i class="fa-solid fa-file-contract"></i>',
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
