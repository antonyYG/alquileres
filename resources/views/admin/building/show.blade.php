<x-admin-layout>
    @php
        $spaces = $building->commercial_spaces;
        $spaceCount = $spaces->count();
        $standCount = $spaces->filter(fn ($space) => $space->cs_type->value === 'STAND')->count();
        $officeCount = $spaces->filter(fn ($space) => $space->cs_type->value === 'OFICINA')->count();
        $statusCounts = [
            'DISPONIBLE' => $spaces->filter(fn ($space) => $space->cs_status->value === 'DISPONIBLE')->count(),
            'ALQUILADO' => $spaces->filter(fn ($space) => $space->cs_status->value === 'ALQUILADO')->count(),
            'MANTENIMIENTO' => $spaces->filter(fn ($space) => $space->cs_status->value === 'MANTENIMIENTO')->count(),
            'INACTIVO' => $spaces->filter(fn ($space) => $space->cs_status->value === 'INACTIVO')->count(),
        ];
    @endphp

    <div class="mx-auto max-w-7xl px-1 py-5 sm:px-4">
        <div class="mb-6 flex flex-col gap-4 border-b border-gray-200 pb-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <a href="{{ route('admin.buildings.index') }}" class="text-sm font-medium text-gray-600 transition hover:text-gray-900">
                    ← Volver a edificios
                </a>
                <div class="mt-3 flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl font-bold tracking-tight text-gray-900">{{ $building->bui_name }}</h1>
                    <span class="rounded-md border border-sky-200 bg-white px-2.5 py-1 font-mono text-xs font-semibold tracking-wider text-gray-700">{{ $building->bui_code }}</span>
                </div>
                <p class="mt-1 flex items-center gap-2 text-sm text-gray-500">
                    <i class="fa-solid fa-location-dot text-gray-400" aria-hidden="true"></i>
                    {{ $building->bui_address }}
                </p>
            </div>
            <x-admin-button type="button" data-modal-open="create-commercial-space">
                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                Agregar espacio
            </x-admin-button>
        </div>

        <section aria-label="Información del edificio" class="mb-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-lg border border-sky-200 bg-white px-4 py-3">
                <span class="text-xs font-medium uppercase tracking-wide text-gray-500">Dirección</span>
                <p class="mt-1 text-sm font-semibold text-gray-900">{{ $building->bui_address }}</p>
            </article>
            <article class="rounded-lg border border-sky-200 bg-white px-4 py-3">
                <span class="text-xs font-medium uppercase tracking-wide text-gray-500">Pisos</span>
                <p class="mt-1 text-sm font-semibold text-gray-900">{{ $building->bui_floors }}</p>
            </article>
            <article class="rounded-lg border border-sky-200 bg-white px-4 py-3">
                <span class="text-xs font-medium uppercase tracking-wide text-gray-500">Servicio base</span>
                <p class="mt-1 text-sm font-semibold text-gray-900">S/ {{ number_format($building->bui_service_amount, 2) }}</p>
            </article>
            <article class="rounded-lg border border-sky-200 bg-white px-4 py-3">
                <span class="text-xs font-medium uppercase tracking-wide text-gray-500">Espacios comerciales</span>
                <p class="mt-1 text-sm font-semibold text-gray-900">{{ $spaceCount }}</p>
            </article>
        </section>

        <section data-space-explorer class="mb-5 rounded-xl border border-sky-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="flex flex-col gap-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="mr-1 font-mono text-[10px] font-semibold uppercase tracking-[0.18em] text-gray-400">Tipo:</span>
                    <button type="button" data-space-filter="type" data-filter-value="ALL" aria-pressed="true" class="rounded-lg border border-slate-900 bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white cursor-pointer">
                        Todos ({{ $spaceCount }})
                    </button>
                    <button type="button" data-space-filter="type" data-filter-value="STAND" aria-pressed="false" class="rounded-lg border border-amber-300 bg-white px-3 py-1.5 text-xs font-semibold text-amber-800 transition hover:bg-amber-50 cursor-pointer">
                        Stands ({{ $standCount }})
                    </button>
                    <button type="button" data-space-filter="type" data-filter-value="OFICINA" aria-pressed="false" class="rounded-lg border border-indigo-300 bg-white px-3 py-1.5 text-xs font-semibold text-indigo-800 transition hover:bg-indigo-50 cursor-pointer">
                        Oficinas ({{ $officeCount }})
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="mr-1 font-mono text-[10px] font-semibold uppercase tracking-[0.18em] text-gray-400">Estado:</span>
                    <button type="button" data-space-filter="status" data-filter-value="ALL" aria-pressed="true" class="rounded-lg border border-slate-900 bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white cursor-pointer">
                        Todos
                    </button>
                    <button type="button" data-space-filter="status" data-filter-value="DISPONIBLE" aria-pressed="false" class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs text-gray-700 transition hover:bg-gray-50 cursor-pointer">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>Disponible ({{ $statusCounts['DISPONIBLE'] }})
                    </button>
                    <button type="button" data-space-filter="status" data-filter-value="ALQUILADO" aria-pressed="false" class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs text-gray-700 transition hover:bg-gray-50 cursor-pointer">
                        <span class="h-2 w-2 rounded-full bg-slate-500"></span>Ocupado ({{ $statusCounts['ALQUILADO'] }})
                    </button>
                    <button type="button" data-space-filter="status" data-filter-value="MANTENIMIENTO" aria-pressed="false" class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs text-gray-700 transition hover:bg-gray-50 cursor-pointer">
                        <span class="h-2 w-2 rounded-full bg-rose-500"></span>Mantenimiento ({{ $statusCounts['MANTENIMIENTO'] }})
                    </button>
                    <button type="button" data-space-filter="status" data-filter-value="INACTIVO" aria-pressed="false" class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs text-gray-700 transition hover:bg-gray-50 cursor-pointer">
                        <span class="h-2 w-2 rounded-full bg-gray-400"></span>Inactivo ({{ $statusCounts['INACTIVO'] }})
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-gray-100 pt-3 text-xs text-gray-600">
                    <span class="inline-flex items-center gap-2">
                        <span class="h-3 w-5 rounded-sm border-t-4 border-amber-500 bg-white"></span>
                        <strong>Stand</strong> · frente abierto
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <span class="h-3 w-5 rounded-sm border-t-4 border-indigo-600 bg-white"></span>
                        <strong>Oficina</strong> · módulo cerrado
                    </span>
                    <span class="text-gray-400">Al filtrar, los espacios que no coinciden se atenúan.</span>
                </div>
            </div>
        </section>

        <section aria-label="Vista arquitectónica referencial" class="overflow-hidden rounded-xl border border-sky-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-gray-200 bg-slate-100 px-4 py-2.5">
                <span class="font-mono text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-600">Corte de elevación · {{ $building->bui_code }}</span>
                <span class="font-mono text-[9px] uppercase tracking-[0.18em] text-slate-400">Azotea / vista frontal</span>
            </div>

            <div class="divide-y divide-slate-200" style="background-color: #f8fafc; background-image: linear-gradient(to right, rgba(148, 163, 184, 0.12) 1px, transparent 1px), linear-gradient(to bottom, rgba(148, 163, 184, 0.12) 1px, transparent 1px); background-size: 20px 20px;">
                @for ($floor = (int) $building->bui_floors; $floor >= 1; $floor--)
                    @php
                        $floorSpaces = $spaces->where('cs_floor', $floor)->sortBy('cs_code');
                    @endphp
                    <div class="grid grid-cols-[48px_minmax(0,1fr)] gap-3 px-3 py-3 sm:grid-cols-[64px_minmax(0,1fr)] sm:gap-4 sm:px-5">
                        <div class="flex flex-col justify-center border-r border-slate-200 pr-2">
                            <span class="font-mono text-sm font-bold text-slate-800">P{{ $floor }}</span>
                            <span class="mt-0.5 text-[10px] text-slate-400">{{ $floorSpaces->count() }} u.</span>
                        </div>

                        <div class="grid grid-cols-2 gap-2 sm:gap-3 xl:grid-cols-4">
                            @forelse ($floorSpaces as $space)
                                @php
                                    $type = $space->cs_type->value;
                                    $status = $space->cs_status->value;
                                    $isStand = $type === 'STAND';
                                    $typeBorder = $isStand ? 'border-amber-500' : 'border-indigo-300';
                                    $typeTop = $isStand ? 'bg-amber-500' : 'bg-indigo-600';
                                    $typeBadge = $isStand ? 'border-amber-200 bg-amber-50 text-amber-800' : 'border-indigo-200 bg-indigo-50 text-indigo-700';
                                    $typeSpan = $isStand ? 'col-span-1' : 'col-span-2';
                                    $statusDot = match ($status) {
                                        'DISPONIBLE' => 'bg-emerald-500',
                                        'ALQUILADO' => 'bg-slate-500',
                                        'MANTENIMIENTO' => 'bg-rose-500',
                                        default => 'bg-gray-400',
                                    };
                                @endphp
                                <article data-space-card data-space-type="{{ $type }}" data-space-status="{{ $status }}" class="{{ $typeSpan }} overflow-hidden rounded-lg border-2 {{ $typeBorder }} bg-white shadow-sm transition duration-200">
                                    <div class="h-1.5 {{ $typeTop }}"></div>
                                    <div class="px-3 py-2.5 sm:px-4">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="truncate font-mono text-xs font-bold text-slate-900">{{ $space->cs_code }}</span>
                                            <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $statusDot }}" title="{{ $status }}" aria-label="{{ $status }}"></span>
                                        </div>
                                        <div class="mt-2 flex items-center justify-between gap-2">
                                            <span class="rounded border px-1.5 py-0.5 font-mono text-[9px] font-semibold uppercase {{ $typeBadge }}">{{ $type }}</span>
                                            <span class="font-mono text-[10px] text-slate-500">{{ number_format($space->cs_area, 2) }} m²</span>
                                        </div>
                                    </div>
                                </article>
                            @empty
                                <div class="col-span-full flex min-h-16 items-center justify-center rounded-lg border border-dashed border-slate-300 bg-white/70 px-3 text-xs text-slate-400">
                                    Sin espacios registrados en este piso
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endfor
            </div>
        </section>
    </div>

    <x-admin-modal id="create-commercial-space" title="Nuevo espacio comercial">
        <form data-loading-form action="{{ route('admin.buildings.commercial-spaces.store', $building) }}" method="POST" enctype="multipart/form-data" class="space-y-5 p-5">
            @csrf

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-admin-form-label for="csType">Tipo de espacio</x-admin-form-label>
                    <select id="csType" name="csType" class="block w-full rounded-lg border border-sky-200 bg-white px-3 py-2.5 text-sm text-gray-900 focus:border-sky-500 focus:outline-none focus:ring-0">
                        <option value="">Selecciona un tipo</option>
                        <option value="STAND" @selected(old('csType') === 'STAND')>Stand</option>
                        <option value="OFICINA" @selected(old('csType') === 'OFICINA')>Oficina</option>
                    </select>
                    <x-admin-form-error for="csType" />
                </div>
                <div>
                    <x-admin-form-label for="csFloor">Piso</x-admin-form-label>
                    <x-admin-form-input type="number" id="csFloor" name="csFloor" min="1" max="{{ $building->bui_floors }}" :value="old('csFloor', 1)"/>
                    <x-admin-form-error for="csFloor" />
                </div>
                <div>
                    <x-admin-form-label for="csWidth">Ancho (m)</x-admin-form-label>
                    <x-admin-form-input type="number" id="csWidth" name="csWidth" min="0.01" step="0.01" :value="old('csWidth')" data-cs-width/>
                    <x-admin-form-error for="csWidth" />
                </div>
                <div>
                    <x-admin-form-label for="csLength">Largo (m)</x-admin-form-label>
                    <x-admin-form-input type="number" id="csLength" name="csLength" min="0.01" step="0.01" :value="old('csLength')" data-cs-length/>
                    <x-admin-form-error for="csLength" />
                </div>
                <div class="sm:col-span-2">
                    <x-admin-form-label for="csArea">Área (m²)</x-admin-form-label>
                    <x-admin-form-input type="number" id="csArea" name="csArea" min="0.01" step="0.01" :value="old('csArea')" data-cs-area/>
                    <p class="mt-1 text-xs text-gray-500">Se calcula con el ancho y el largo; puedes corregirlo si hace falta.</p>
                    <x-admin-form-error for="csArea" />
                </div>
                <div class="sm:col-span-2">
                    <x-admin-form-label for="csImagePath">Imagen referencial</x-admin-form-label>
                    <x-admin-form-input type="file" id="csImagePath" name="csImagePath" accept="image/jpeg,image/png,image/webp" />
                    <p class="mt-1 text-xs text-gray-500">JPG, PNG o WebP; máximo 5 MB.</p>
                    <x-admin-form-error for="csImagePath" />
                </div>
                <div class="sm:col-span-2">
                    <x-admin-form-label for="csObservations">Observaciones</x-admin-form-label>
                    <textarea id="csObservations" name="csObservations" rows="3" class="block w-full rounded-lg border border-sky-200 bg-white px-3 py-2.5 text-sm text-gray-900 placeholder:text-gray-400 focus:border-sky-500 focus:outline-none focus:ring-0">{{ old('csObservations') }}</textarea>
                    <x-admin-form-error for="csObservations" />
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
                <button type="button" data-modal-close class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-4 focus:ring-gray-200">Cancelar</button>
                <x-admin-button type="submit" data-loading-submit>
                    <span data-button-label>Guardar espacio</span>
                    <span class="hidden" data-button-loading-label>Guardando...</span>
                    <i class="fa-solid fa-spinner fa-spin hidden" aria-hidden="true" data-button-spinner></i>
                </x-admin-button>
            </div>
        </form>
    </x-admin-modal>
</x-admin-layout>
