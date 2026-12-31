<x-admin-layout>
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        {{-- Encabezado --}}
        <div class="mb-7 flex flex-col gap-3 border-b border-slate-200 pb-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="font-mono text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-400">
                    Gestión de arrendamientos
                </span>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Contratos</h1>
                <p class="mt-0.5 text-sm text-slate-500">
                    Mostrando {{ $contracts->count() }} de {{ $contracts->total() }} registrados
                </p>
            </div>

            <a href="{{ route('admin.contracts.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800">
                <span aria-hidden="true" class="text-lg leading-none">+</span>
                Nuevo contrato
            </a>
        </div>

        {{-- Cuadrícula de contratos --}}
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($contracts as $contract)
                @php
                    $statusStyles = match ($contract->cont_status) {
                        'ACTIVO' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                        'CULMINADO' => 'border-slate-300 bg-slate-100 text-slate-700',
                        'ANULADO' => 'border-rose-200 bg-rose-50 text-rose-700',
                        default => 'border-slate-200 bg-slate-50 text-slate-600',
                    };

                    $clientName = optional($contract->client)->cli_full_name
                        ?? optional($contract->client)->cli_name
                        ?? 'Cliente #' . $contract->cli_id;

                    $spaceCode = optional($contract->commercialSpace)->cs_code
                        ?? 'Espacio #' . $contract->cs_id;

                    $spaceFloor = optional($contract->commercialSpace)->cs_floor;
                    $buildingName = optional(optional($contract->commercialSpace)->building)->bui_name;
                @endphp

                <article class="group flex h-full flex-col overflow-hidden rounded-xl border border-slate-200 bg-white transition duration-200 hover:border-slate-400 hover:shadow-md">

                    {{-- Cabecera técnica de la card --}}
                    <div class="border-b border-slate-200 bg-slate-50/80 px-5 py-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded border border-slate-300 bg-white px-2 py-0.5 font-mono text-[11px] font-semibold tracking-wider text-slate-800">
                                {{ $contract->cont_code }}
                            </span>

                            <span class="rounded-full border px-2.5 py-0.5 font-mono text-[10px] font-semibold uppercase tracking-wider {{ $statusStyles }}">
                                {{ $contract->cont_status }}
                            </span>
                        </div>

                        <h2 class="mt-3 truncate text-lg font-semibold text-slate-900" title="{{ $clientName }}">
                            {{ $clientName }}
                        </h2>

                        <p class="mt-1 flex items-center gap-1.5 font-mono text-xs text-slate-500">
                            <i class="fa-solid fa-store text-[11px] text-slate-400" aria-hidden="true"></i>
                            <span class="truncate">
                                {{ $spaceCode }}
                                @if (!is_null($spaceFloor) && $spaceFloor !== '')
                                    · Piso {{ $spaceFloor }}
                                @endif
                                @if ($buildingName)
                                    · {{ $buildingName }}
                                @endif
                            </span>
                        </p>
                    </div>

                    {{-- Cuerpo de ficha --}}
                    <div class="flex flex-1 flex-col p-5">
                        {{-- Vigencia --}}
                        <div class="flex items-center justify-between rounded-lg border border-slate-100 bg-slate-50/60 px-3 py-2 text-xs text-slate-600">
                            <span class="font-mono uppercase tracking-wider text-slate-400">Vigencia</span>
                            <span class="font-mono font-medium text-slate-800">
                                {{ \Illuminate\Support\Carbon::parse($contract->cont_start_date)->format('d/m/Y') }}
                                →
                                {{ \Illuminate\Support\Carbon::parse($contract->cont_end_date)->format('d/m/Y') }}
                            </span>
                        </div>

                        {{-- Montos y día de pago --}}
                        <div class="mt-4 grid grid-cols-3 divide-x divide-slate-200 rounded-lg border border-slate-200 bg-slate-50/70">
                            <div class="px-3 py-2.5">
                                <span class="block font-mono text-[10px] uppercase tracking-wider text-slate-400">Mensual</span>
                                <span class="mt-0.5 block font-mono text-sm font-semibold text-slate-900">
                                    S/ {{ number_format($contract->cont_monthly_amount, 2) }}
                                </span>
                            </div>

                            <div class="px-3 py-2.5">
                                <span class="block font-mono text-[10px] uppercase tracking-wider text-slate-400">Garantía</span>
                                <span class="mt-0.5 block font-mono text-sm font-semibold text-slate-900">
                                    S/ {{ number_format($contract->cont_guarantee_amount, 2) }}
                                </span>
                            </div>

                            <div class="px-3 py-2.5">
                                <span class="block font-mono text-[10px] uppercase tracking-wider text-slate-400">Día pago</span>
                                <span class="mt-0.5 block font-mono text-sm font-semibold text-slate-900">
                                    Día {{ $contract->cont_payment_day }}
                                </span>
                            </div>
                        </div>

                        {{-- Observaciones cortas --}}
                        @if ($contract->cont_observations)
                            <p class="mt-4 line-clamp-2 text-xs text-slate-500" title="{{ $contract->cont_observations }}">
                                {{ $contract->cont_observations }}
                            </p>
                        @endif

                        {{-- Documento y acciones alineadas abajo --}}
                        <div class="mt-auto pt-5">
                            @if ($contract->cont_document_path)
                                <a href="{{ \Illuminate\Support\Facades\Storage::url($contract->cont_document_path) }}"
                                    target="_blank" rel="noopener noreferrer"
                                    class="mb-2.5 flex w-full items-center justify-center gap-1.5 rounded-lg border border-sky-200 bg-sky-50/60 px-3 py-1.5 text-xs font-medium text-sky-800 transition hover:bg-sky-100">
                                    <i class="fa-solid fa-file-contract" aria-hidden="true"></i>
                                    Ver documento adjunto
                                </a>
                            @endif

                            <div class="flex items-center gap-2.5">
                                <a href="{{ route('admin.contracts.show', $contract) }}"
                                    class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-slate-900 px-3.5 py-2 text-sm font-medium text-white transition hover:bg-slate-700">
                                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                    Ver
                                </a>

                                <a href="{{ route('admin.contracts.edit', $contract) }}"
                                    class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">
                                    <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                    Editar
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-xl border border-dashed border-slate-300 bg-slate-50 px-6 py-14 text-center">
                    <span class="font-mono text-xs uppercase tracking-[0.2em] text-slate-400">Sin registros</span>
                    <p class="mt-2 text-sm font-semibold text-slate-900">Aún no hay contratos registrados</p>
                    <p class="mt-1 text-sm text-slate-500">Crea el primer contrato para asociar un cliente a un espacio comercial.</p>
                </div>
            @endforelse
        </div>

        {{-- Paginación --}}
        @if ($contracts->hasPages())
            <div class="mt-8 border-t border-slate-200 pt-6">
                {{ $contracts->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>