<x-admin-layout>
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        {{-- Encabezado --}}
        <div class="mb-7 flex flex-col gap-3 border-b border-slate-200 pb-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="font-mono text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-400">
                    Catálogo de propiedades
                </span>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Edificios</h1>
                <p class="mt-0.5 text-sm text-slate-500">
                    Mostrando {{ $buildings->count() }} de {{ $buildings->total() }} registrados
                </p>
            </div>

            <a href="{{ route('buildings.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Nuevo edificio
            </a>
        </div>

        {{-- Cuadrícula de portafolio --}}
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($buildings as $building)
                @php
                    $totalFloors = max(1, (int) $building->bui_floors);
                    $visibleFloors = min($totalFloors, 8);
                    $extraFloors = $totalFloors - $visibleFloors;

                    // Altura por piso para que edificios más altos siempre se vean más altos
                    $floorHeight = match ($visibleFloors) {
                        1 => 28,
                        2 => 26,
                        3 => 22,
                        4 => 20,
                        5 => 18,
                        6 => 16,
                        7 => 15,
                        default => 14,
                    };
                    $windowHeight = max(6, (int) round($floorHeight * 0.45));
                    $doorHeight = max(9, $floorHeight - 5);
                    $facadeHeight = ($visibleFloors * $floorHeight) + 6;

                    // Semilla estable a partir de bui_code (sin parpadeos al recargar)
                    $seed = abs(crc32((string) $building->bui_code));
                    $variant = $seed % 3;

                    $towerWidth = match ($variant) {
                        0 => 'w-24',
                        1 => 'w-28',
                        default => 'w-32',
                    };
                    $windowsPerFloor = match ($variant) {
                        0 => 3,
                        1 => 4,
                        default => 5,
                    };
                @endphp

                <article class="group flex h-full flex-col overflow-hidden rounded-xl border border-slate-200 bg-white transition duration-200 hover:border-slate-400 hover:shadow-md">

                    {{-- Lienzo arquitectónico con cuadrícula técnica --}}
                    <div class="relative flex h-48 items-end justify-center overflow-hidden border-b-2 border-slate-800 bg-slate-50 px-4 pt-10"
                        style="background-image: linear-gradient(to right, rgba(148, 163, 184, 0.16) 1px, transparent 1px), linear-gradient(to bottom, rgba(148, 163, 184, 0.16) 1px, transparent 1px); background-size: 16px 16px;">

                        {{-- Sello técnico superior izquierdo (código) --}}
                        <span class="absolute left-3 top-3 rounded border border-slate-300 bg-white/95 px-2 py-0.5 font-mono text-[11px] font-semibold tracking-wider text-slate-800 shadow-xs">
                            {{ $building->bui_code }}
                        </span>

                        {{-- Etiqueta técnica superior derecha --}}
                        <span class="absolute right-3 top-3.5 font-mono text-[10px] uppercase tracking-[0.18em] text-slate-400">
                            Elevación
                        </span>

                        {{-- Silueta + cota vertical --}}
                        <div class="flex w-full items-end justify-center">

                            {{-- Torre dinámica --}}
                            <div class="flex flex-col items-center">
                                @if ($extraFloors > 0)
                                    <span class="mb-1 rounded-full bg-slate-800 px-2 py-0.5 font-mono text-[10px] font-medium text-white">
                                        +{{ $extraFloors }} niveles
                                    </span>
                                @endif

                                {{-- Remate superior / azotea --}}
                                <div class="{{ $towerWidth }} h-1.5 border-x-2 border-t-2 border-slate-800 bg-slate-200 transition-colors group-hover:bg-amber-100"></div>

                                {{-- Niveles del edificio (del más alto al piso 1) --}}
                                <div class="{{ $towerWidth }} flex flex-col border-x-2 border-slate-800 bg-white">
                                    @for ($floor = $visibleFloors; $floor >= 1; $floor--)
                                        <div class="flex items-center {{ $floor === 1 ? 'justify-between px-2 items-end bg-slate-100/80' : 'justify-center gap-1.5 px-2 border-b border-slate-200' }}"
                                            style="height: {{ $floorHeight }}px;">

                                            @if ($floor === 1)
                                                {{-- Planta baja con acceso principal --}}
                                                <span class="mb-1 w-2.5 rounded-[1px] bg-slate-300 transition-colors group-hover:bg-amber-300"
                                                    style="height: {{ $windowHeight }}px;"></span>
                                                <span class="w-4 rounded-t-[2px] border-x border-t border-slate-700 bg-slate-800 transition-colors group-hover:bg-amber-500"
                                                    style="height: {{ $doorHeight }}px;"></span>
                                                <span class="mb-1 w-2.5 rounded-[1px] bg-slate-300 transition-colors group-hover:bg-amber-300"
                                                    style="height: {{ $windowHeight }}px;"></span>
                                            @else
                                                {{-- Pisos superiores con ventanas determinísticas --}}
                                                @for ($w = 1; $w <= $windowsPerFloor; $w++)
                                                    @php
                                                        $isLit = (($seed >> (($floor * 3 + $w) % 24)) & 1) === 1;
                                                    @endphp
                                                    <span class="flex-1 rounded-[1px] transition-colors {{ $isLit ? 'bg-slate-700 group-hover:bg-amber-400' : 'bg-slate-200' }}"
                                                        style="height: {{ $windowHeight }}px;"></span>
                                                @endfor
                                            @endif
                                        </div>
                                    @endfor
                                </div>
                            </div>

                            {{-- Cota vertical arquitectónica --}}
                            <div class="ml-3 flex items-center gap-1.5 self-end" style="height: {{ $facadeHeight }}px;">
                                <div class="flex h-full flex-col items-center">
                                    <span class="h-px w-2 bg-slate-400"></span>
                                    <span class="w-px flex-1 bg-slate-300"></span>
                                    <span class="h-px w-2 bg-slate-400"></span>
                                </div>
                                <span class="whitespace-nowrap font-mono text-[10px] font-semibold tracking-wider text-slate-500">
                                    {{ $totalFloors }}P
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Ficha técnica --}}
                    <div class="flex flex-1 flex-col p-5">
                        <h2 class="text-lg font-semibold leading-snug text-slate-900 transition-colors group-hover:text-slate-700">
                            {{ $building->bui_name }}
                        </h2>

                        <p class="mt-1.5 flex items-start gap-1.5 text-sm text-slate-500" title="{{ $building->bui_address }}">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.686-6-10a6 6 0 1 1 12 0c0 4.314-6 10-6 10z" />
                                <circle cx="12" cy="11" r="2.5" />
                            </svg>
                            <span class="line-clamp-2">{{ $building->bui_address }}</span>
                        </p>

                        {{-- Datos clave tipo cuadro de plano --}}
                        <div class="mt-5 grid grid-cols-2 divide-x divide-slate-200 rounded-lg border border-slate-200 bg-slate-50/70">
                            <div class="px-3 py-2.5">
                                <span class="block font-mono text-[10px] uppercase tracking-wider text-slate-400">Niveles</span>
                                <span class="mt-0.5 block font-mono text-sm font-semibold text-slate-900">
                                    {{ $totalFloors }} {{ $totalFloors === 1 ? 'piso' : 'pisos' }}
                                </span>
                            </div>
                            <div class="px-3 py-2.5">
                                <span class="block font-mono text-[10px] uppercase tracking-wider text-slate-400">Servicio base</span>
                                <span class="mt-0.5 block font-mono text-sm font-semibold text-slate-900">
                                    S/ {{ number_format($building->bui_service_amount, 2) }}
                                </span>
                            </div>
                        </div>

                        {{-- Botones alineados siempre abajo --}}
                        <div class="mt-auto flex items-center gap-2.5 pt-5">
                            <a href="{{ route('buildings.show', $building) }}"
                            class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-slate-900 px-3.5 py-2 text-sm font-medium text-white transition hover:bg-slate-700">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-7.5 9.75-7.5 9.75 7.5 9.75 7.5-3.75 7.5-9.75 7.5S2.25 12 2.25 12z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                Ver
                            </a>

                            <a href="{{ route('buildings.edit', $building) }}"
                            class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                </svg>
                                Editar
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-xl border border-dashed border-slate-300 bg-slate-50 px-6 py-14 text-center">
                    <span class="font-mono text-xs uppercase tracking-[0.2em] text-slate-400">Sin registros</span>
                    <p class="mt-2 text-sm font-semibold text-slate-900">Aún no hay edificios en tu portafolio</p>
                    <p class="mt-1 text-sm text-slate-500">Agrega el primer edificio para generar su ficha arquitectónica.</p>
                </div>
            @endforelse
        </div>

        {{-- Paginación --}}
        @if ($buildings->hasPages())
            <div class="mt-8 border-t border-slate-200 pt-6">
                {{ $buildings->links() }}
            </div>
        @endif

    </div>
</x-admin-layout>