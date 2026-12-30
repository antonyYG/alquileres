<x-admin-layout>

    <div class="mx-auto max-w-6xl px-1 py-5 sm:px-4">
        <div class="mb-6">
            <a href="{{ route('admin.clients.index') }}"
                class="text-sm font-medium text-gray-600 transition hover:text-gray-900">
                ← Volver a clientes
            </a>
            <h1 class="mt-3 text-2xl font-bold tracking-tight text-gray-900">Registrar cliente</h1>
            <p class="mt-1 text-sm text-gray-500">Completa los datos personales, ubicación y adjunta el documento de identidad.</p>
        </div>

        <div class="overflow-hidden rounded-xl border border-sky-200 bg-white shadow-sm">
            <div class="border-b border-gray-100 px-5 py-4 sm:px-6">
                <h2 class="font-semibold text-gray-900">Datos del cliente</h2>
                <p class="mt-1 text-sm text-gray-500">El identificador único (slug) se asignará automáticamente al guardar.</p>
            </div>

            <form id="client-create-form" data-loading-form action="{{ route('admin.clients.store') }}"
                method="POST" enctype="multipart/form-data" class="p-5 sm:p-6">
                @csrf

                <div class="flex flex-col">
                    {{-- Nombre completo --}}
                    <div>
                        <x-admin-form-label for="cliFullName">Nombre completo</x-admin-form-label>
                        <x-admin-form-input id="cliFullName" name="cliFullName" :value="old('cliFullName')"
                            placeholder="Juan Pérez García" maxlength="255" autocomplete="name" required />
                        <x-admin-form-error for="cliFullName" />
                    </div>

                    {{-- DNI y Teléfono --}}
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div>
                            <x-admin-form-label for="cliDni">DNI</x-admin-form-label>
                            <x-admin-form-input id="cliDni" name="cliDni" :value="old('cliDni')"
                                placeholder="12345678" maxlength="8" minlength="8" inputmode="numeric" required />
                                <p id="dni-message" class="mt-1 text-xs text-gray-500"></p>
                            <x-admin-form-error for="cliDni" />
                        </div>

                        <div>
                            <x-admin-form-label for="cliPhone">Teléfono / Celular</x-admin-form-label>
                            <x-admin-form-input type="tel" id="cliPhone" name="cliPhone" :value="old('cliPhone')"
                                placeholder="987654321" maxlength="9" minlength="9" inputmode="numeric" required />
                            <x-admin-form-error for="cliPhone" />
                        </div>
                    </div>

                    {{-- Ubicación: Departamento, Provincia, Distrito --}}
                    <div class="mt-5 grid gap-5 sm:grid-cols-3">
                        <div>
                            <x-admin-form-label for="cliDepartament">Departamento</x-admin-form-label>
                            <x-admin-form-input id="cliDepartament" name="cliDepartament" :value="old('cliDepartament')"
                                placeholder="Junín" maxlength="255" required />
                            <x-admin-form-error for="cliDepartament" />
                        </div>

                        <div>
                            <x-admin-form-label for="cliProvince">Provincia</x-admin-form-label>
                            <x-admin-form-input id="cliProvince" name="cliProvince" :value="old('cliProvince')"
                                placeholder="Huancayo" maxlength="255" required />
                            <x-admin-form-error for="cliProvince" />
                        </div>

                        <div>
                            <x-admin-form-label for="cliDistrict">Distrito</x-admin-form-label>
                            <x-admin-form-input id="cliDistrict" name="cliDistrict" :value="old('cliDistrict')"
                                placeholder="El Tambo" maxlength="255" required />
                            <x-admin-form-error for="cliDistrict" />
                        </div>
                    </div>

                    {{-- Dirección --}}
                    <div class="mt-5">
                        <x-admin-form-label for="cliAddress">Dirección</x-admin-form-label>
                        <x-admin-form-input id="cliAddress" name="cliAddress" :value="old('cliAddress')"
                            placeholder="Av. Ejemplo 123" maxlength="255" autocomplete="street-address" required />
                        <x-admin-form-error for="cliAddress" />
                    </div>

                    {{-- Archivo DNI --}}
                    <div class="mt-5">
                        <x-admin-form-label for="cliFileDni">Archivo del DNI (PDF o imagen)</x-admin-form-label>
                        <input type="file" id="cliFileDni" name="cliFileDni" accept=".pdf,.jpg,.jpeg,.png" required
                            class="mt-1 block w-full cursor-pointer rounded-lg border border-gray-300 bg-white text-sm text-gray-700 file:mr-4 file:cursor-pointer file:border-0 file:bg-sky-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-sky-700 hover:file:bg-sky-100 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-200" />
                        <p class="mt-1 text-xs text-gray-500">Formatos permitidos: PDF, JPG o PNG.</p>
                        <x-admin-form-error for="cliFileDni" />
                    </div>

                    {{-- Acciones --}}
                    <div
                        class="mt-6 flex flex-col-reverse gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-end">
                        <a href="{{ route('admin.clients.index') }}"
                            class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-4 focus:ring-gray-200">
                            Cancelar
                        </a>
                        <x-admin-button type="submit" data-loading-submit>
                            <span data-button-label>Guardar cliente</span>
                            <span class="hidden" data-button-loading-label>Guardando...</span>
                            <i class="fa-solid fa-spinner fa-spin hidden" aria-hidden="true" data-button-spinner></i>
                        </x-admin-button>
                    </div>
                </div>
            </form>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', () => {

    const dniInput = document.getElementById('cliDni');
    const nameInput = document.getElementById('cliFullName');
    const message = document.getElementById('dni-message');

    let controller = null;

    dniInput.addEventListener('input', async () => {

        // Permitir únicamente números
        dniInput.value = dniInput.value.replace(/\D/g, '');

        const dni = dniInput.value.trim();

        // Si no tiene 8 dígitos, no consultar
        if (dni.length !== 8) {
            if (controller) {
                controller.abort();
                controller = null;
            }

            message.textContent = '';
            nameInput.value = '';
            return;
        }

        // Cancelar petición anterior
        if (controller) {
            controller.abort();
        }

        controller = new AbortController();

        message.textContent = 'Consultando DNI...';
        message.className = 'mt-1 text-xs text-blue-600';

        try {

            // Construir URL con el parámetro DNI
            const url = new URL(
                "{{ route('admin.clients.check-dni') }}",
                window.location.origin
            );

            url.searchParams.set('dni', dni);

            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: controller.signal
            });

            // Comprobar que la respuesta sea JSON
            const contentType = response.headers.get('content-type');

            if (!contentType || !contentType.includes('application/json')) {
                throw new Error(
                    `El servidor devolvió una respuesta no válida (${response.status}).`
                );
            }

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.message || 'No se pudo consultar el DNI.'
                );
            }

            if (!data.success) {
                throw new Error('No se encontraron datos para este DNI.');
            }

            // Completar nombre completo
            nameInput.value = [
                data.nombres,
                data.apellidoPaterno,
                data.apellidoMaterno
            ].filter(Boolean).join(' ');

            message.textContent = 'DNI consultado correctamente.';
            message.className = 'mt-1 text-xs text-green-600';

        } catch (error) {

            if (error.name === 'AbortError') return;

            nameInput.value = '';

            message.textContent = error.message;
            message.className = 'mt-1 text-xs text-red-600';

            console.error('Error al consultar DNI:', error);

        } finally {
            if (controller?.signal.aborted === false) {
                controller = null;
            }
        }

    });

});
</script>

</x-admin-layout>
