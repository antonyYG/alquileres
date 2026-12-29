<x-admin-layout>
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- Encabezado de la sección --}}
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edificios</h1>
            <p class="text-sm text-slate-500">
                Mostrando {{ $buildings->count() }} de {{ $buildings->total() }} propiedades registradas
            </p>
        </div>

        <a href="{{ route('buildings.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-slate-800">
            + Nuevo edificio
        </a>
    </div>

    {{-- Cuadrícula de portafolio --}}
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($buildings as $building)
            <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-md">

                {{-- Portada / Cabecera visual --}}
                <div class="relative flex h-28 items-end justify-between overflow-hidden bg-slate-800 p-4">
                    {{-- Detalle geométrico sutil --}}
                    <div class="pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-full bg-white/10"></div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/10 backdrop-blur-sm">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-4h6v4M9 9h.01M15 9h.01M9 13h.01M15 13h.01" />
                        </svg>
                    </div>

                    <span class="rounded-full bg-white/95 px-3 py-1 text-xs font-semibold tracking-wide text-slate-800 shadow-sm">
                        {{ $building->bui_code }}
                    </span>
                </div>

                {{-- Contenido principal --}}
                <div class="flex flex-1 flex-col p-5">
                    <h2 class="text-lg font-semibold text-slate-900 group-hover:text-indigo-600 transition-colors">
                        {{ $building->bui_name }}
                    </h2>

                    <p class="mt-1.5 flex items-start gap-1.5 text-sm text-slate-500" title="{{ $building->bui_address }}">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.686-6-10a6 6 0 1 1 12 0c0 4.314-6 10-6 10z" />
                            <circle cx="12" cy="11" r="2.5" />
                        </svg>
                        <span class="line-clamp-2">{{ $building->bui_address }}</span>
                    </p>

                    {{-- Métricas clave --}}
                    <div class="mt-5 grid grid-cols-2 gap-3 rounded-xl bg-slate-50 p-3 ring-1 ring-slate-100">
                        <div>
                            <span class="block text-xs font-medium text-slate-500">Pisos</span>
                            <span class="mt-0.5 block text-base font-semibold text-slate-900">
                                {{ $building->bui_floors }}
                            </span>
                        </div>
                        <div class="border-l border-slate-200 pl-3">
                            <span class="block text-xs font-medium text-slate-500">Servicio base</span>
                            <span class="mt-0.5 block text-base font-semibold text-slate-900">
                                {{-- Cambia S/ por tu moneda si aplica --}}
                                S/ {{ number_format($building->bui_service_amount, 2) }}
                            </span>
                        </div>
                    </div>

                    {{-- Botones de acción (siempre al fondo) --}}
                    <div class="mt-auto flex items-center gap-2.5 pt-5">
                        <a href="{{ route('buildings.show', $building) }}"
                           class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-medium text-white transition hover:bg-indigo-700">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-7.5 9.75-7.5 9.75 7.5 9.75 7.5-3.75 7.5-9.75 7.5S2.25 12 2.25 12z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            Ver
                        </a>

                        <a href="{{ route('buildings.edit', $building) }}"
                           class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                            </svg>
                            Editar
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-6 py-12 text-center">
                <p class="text-sm font-medium text-slate-900">Aún no hay edificios registrados</p>
                <p class="mt-1 text-sm text-slate-500">Crea el primero para comenzar a gestionar tus alquileres.</p>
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