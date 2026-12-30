<x-admin-layout>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        {{-- Alertas de éxito y errores --}}
        @if (session('success'))
            <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-7 flex flex-col gap-3 border-b border-slate-200 pb-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="font-mono text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-400">
                    Catálogo de clientes
                </span>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Clientes</h1>
                <p class="mt-0.5 text-sm text-slate-500">
                    Mostrando {{ $clients->count() }} de {{ $clients->total() }} registrados
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                {{-- Formulario de importación Excel/CSV --}}
                <form action="{{ route('admin.clients.import') }}" method="POST" enctype="multipart/form-data"
                    class="flex flex-wrap items-center gap-2">
                    @csrf

                    <label for="excel_file"
                        class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                        <i class="fa-regular fa-file-excel text-emerald-600" aria-hidden="true"></i>
                        <span id="excel-file-name">Elegir Excel/CSV</span>
                        <input id="excel_file" name="file" type="file" accept=".xlsx,.csv" required
                            class="sr-only"
                            onchange="document.getElementById('excel-file-name').textContent = this.files[0]?.name ?? 'Elegir Excel/CSV'">
                    </label>

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-emerald-700">
                        Importar
                    </button>
                </form>

                <a href="{{ route('admin.clients.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800">
                    <span aria-hidden="true" class="text-lg leading-none">+</span>
                    Nuevo Cliente
                </a>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-sky-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="px-5 py-3.5">Cliente</th>
                            <th scope="col" class="px-4 py-3.5">DNI</th>
                            <th scope="col" class="px-4 py-3.5">Teléfono</th>
                            <th scope="col" class="px-4 py-3.5">Ubicación</th>
                            <th scope="col" class="px-4 py-3.5">Archivo DNI</th>
                            <th scope="col" class="px-5 py-3.5 text-right">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($clients as $client)
                            <tr class="transition hover:bg-sky-50/40">
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-slate-900">{{ $client->cli_full_name }}</div>
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 font-mono text-slate-700">
                                    {{ $client->cli_dni }}
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 font-mono text-slate-700">
                                    {{ $client->cli_phone }}
                                </td>

                                <td class="px-4 py-4">
                                    <div class="text-slate-800">
                                        {{ $client->cli_district }}, {{ $client->cli_province }}
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        {{ $client->cli_departament }} · {{ $client->cli_address }}
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-4 py-4">
                                    @if ($client->cli_file_dni)
                                        <a href="{{ Storage::url($client->cli_file_dni) }}" target="_blank" rel="noopener"
                                            class="inline-flex items-center gap-1.5 rounded-md border border-sky-200 bg-sky-50/60 px-2.5 py-1 text-xs font-medium text-sky-800 transition hover:bg-sky-100">
                                            <i class="fa-regular fa-file-lines" aria-hidden="true"></i>
                                            Ver DNI
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-400">Sin archivo</span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <form action="#" method="POST"
                                            onsubmit="return confirm('¿Eliminar este cliente?');">
                                            @csrf
                                            @method('DELETE')
                                            <x-admin-button type="submit" variant="danger"
                                                class="!px-3 !py-1.5 !text-xs">
                                                Eliminar
                                            </x-admin-button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <p class="text-sm font-medium text-slate-700">No hay clientes registrados</p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        Crea el primero usando el botón «Nuevo Cliente» o importa un archivo Excel/CSV.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($clients->hasPages())
                <div class="border-t border-slate-100 bg-slate-50/50 px-5 py-3">
                    {{ $clients->links() }}
                </div>
            @endif
        </div>
    </div>

</x-admin-layout>
