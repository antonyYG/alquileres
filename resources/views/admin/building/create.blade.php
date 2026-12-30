<x-admin-layout>
    <div class="mx-auto max-w-6xl px-1 py-5 sm:px-4">
        <div class="mb-6">
            <a href="{{ route('admin.buildings.index') }}" class="text-sm font-medium text-gray-600 transition hover:text-gray-900">
                ← Volver a edificios
            </a>
            <h1 class="mt-3 text-2xl font-bold tracking-tight text-gray-900">Registrar edificio</h1>
            <p class="mt-1 text-sm text-gray-500">Completa los datos y revisa la vista previa del edificio.</p>
        </div>

        <div class="overflow-hidden rounded-xl border border-sky-200 bg-white shadow-sm">
            <div class="border-b border-gray-100 px-5 py-4 sm:px-6">
                <h2 class="font-semibold text-gray-900">Datos del edificio</h2>
                <p class="mt-1 text-sm text-gray-500">El código se asignará automáticamente al guardar.</p>
            </div>

            <form id="building-create-form" data-loading-form action="{{ route('admin.buildings.store') }}" method="POST" class="grid gap-6 p-5 sm:p-6 lg:grid-cols-[minmax(0,1fr)_320px]">
                @csrf

                <div class="flex flex-col">
                    <div class="grid gap-5 sm:grid-cols-[minmax(0,1fr)_140px]">
                        <div>
                            <x-admin-form-label for="buiName">Nombre del edificio</x-admin-form-label>
                            <x-admin-form-input id="buiName" name="buiName" placeholder="Edificio Central" maxlength="150" autocomplete="organization" required data-building-name />
                            <x-admin-form-error for="buiName" />
                        </div>

                        <div>
                            <x-admin-form-label for="buiFloors">Cantidad de pisos</x-admin-form-label>
                            <x-admin-form-input type="number" id="buiFloors" name="buiFloors" min="1" max="65535" value="3" required data-building-floors />
                            <x-admin-form-error for="buiFloors" />
                        </div>
                    </div>

                    <div class="mt-5">
                        <x-admin-form-label for="buiAddress">Dirección</x-admin-form-label>
                        <x-admin-form-input id="buiAddress" name="buiAddress" placeholder="Av. Ejemplo 123, Lima" maxlength="255" autocomplete="street-address" required />
                        <x-admin-form-error for="buiAddress" />
                    </div>

                    <div class="mt-auto flex flex-col-reverse gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-end">
                        <a href="{{ route('admin.buildings.index') }}" class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-4 focus:ring-gray-200">
                            Cancelar
                        </a>
                        <x-admin-button type="submit" data-loading-submit>
                            <span data-button-label>Guardar edificio</span>
                            <span class="hidden" data-button-loading-label>Guardando...</span>
                            <i class="fa-solid fa-spinner fa-spin hidden" aria-hidden="true" data-button-spinner></i>
                        </x-admin-button>
                    </div>
                </div>

                <aside aria-label="Vista previa del edificio" class="overflow-hidden rounded-lg border border-sky-200 bg-white">
                    <div class="relative flex min-h-80 items-end justify-center overflow-hidden px-5 pt-14" style="background-color: #f8fafc; background-image: linear-gradient(to right, rgba(148, 163, 184, 0.16) 1px, transparent 1px), linear-gradient(to bottom, rgba(148, 163, 184, 0.16) 1px, transparent 1px); background-size: 20px 20px;">
                        <span data-building-code class="absolute left-3 top-3 rounded border border-sky-200 bg-white px-2.5 py-1 font-mono text-[11px] font-semibold tracking-wider text-gray-700 shadow-sm">ED · NUEVO</span>
                        <span class="absolute right-3 top-4 font-mono text-[10px] uppercase tracking-[0.18em] text-gray-400">Elevación</span>

                        <div class="flex items-end gap-3 pb-0">
                            <div class="flex flex-col items-center">
                                <span data-building-extra class="mb-1 hidden rounded-full bg-slate-700 px-2 py-0.5 font-mono text-[10px] font-medium text-white"></span>
                                <div class="h-2 w-36 border-x-2 border-t-2 border-slate-700 bg-slate-200"></div>
                                <div data-building-facade class="flex w-36 flex-col border-x-2 border-slate-700 bg-white"></div>
                            </div>
                            <div data-building-measure class="mb-1 flex items-center gap-2" aria-hidden="true">
                                <div class="flex h-full flex-col items-center">
                                    <span class="h-px w-2 bg-slate-400"></span>
                                    <span class="w-px flex-1 bg-slate-300"></span>
                                    <span class="h-px w-2 bg-slate-400"></span>
                                </div>
                                <span data-building-floor-label class="whitespace-nowrap font-mono text-[10px] font-semibold tracking-wider text-slate-500">8P</span>
                            </div>
                        </div>
                    </div>
                    <div class="border-t border-gray-100 px-4 py-3">
                        <p data-building-preview-name class="truncate text-sm font-semibold text-gray-900">Nombre del edificio</p>
                        <p data-building-preview-floors class="mt-0.5 text-xs text-gray-500">8 pisos</p>
                    </div>
                </aside>
            </form>
        </div>
    </div>
</x-admin-layout>
