<x-admin-layout>

    <div class="mx-auto max-w-6xl px-1 py-5 sm:px-4">

        <div class="mb-6">
            <a href="{{ route('admin.contracts.index') }}"
                class="text-sm font-medium text-gray-600 transition hover:text-gray-900">
                ← Volver a contratos
            </a>

            <h1 class="mt-3 text-2xl font-bold tracking-tight text-gray-900">
                Registrar contrato
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Asigna un cliente y un espacio comercial, establece los importes
                y las condiciones del contrato.
            </p>
        </div>

        <div class="overflow-hidden rounded-xl border border-sky-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 px-5 py-4 sm:px-6">
                <h2 class="font-semibold text-gray-900">Datos del contrato</h2>
            </div>

            <form action="{{ route('admin.contracts.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="p-5 sm:p-6">

                @csrf

                {{-- Cliente, edificio y espacio --}}
                <div class="grid gap-5 sm:grid-cols-3">

                    <div>
                        <x-admin-form-label for="cli_id">
                            Cliente
                        </x-admin-form-label>

                        <div class="mt-1">
                            <x-select-search
                                id="cli_id"
                                name="cliId"
                                :options="$client"
                                option-value="cli_id"
                                option-label="cli_full_name"
                                :value="old('cliId')"
                                placeholder="Selecciona un cliente..."
                                search-placeholder="Buscar cliente..."
                                required
                            />
                        </div>

                        <x-admin-form-error for="cliId" />
                    </div>

                    <div>
                        <x-admin-form-label for="building_id">
                            Edificio
                        </x-admin-form-label>

                        <div class="mt-1">
                            <x-select-search
                                id="building_id"
                                name="buildingId"
                                :options="$building"
                                option-value="bui_slug"
                                option-label="bui_name"
                                :value="old('buildingId')"
                                placeholder="Selecciona un edificio..."
                                search-placeholder="Buscar edificio..."
                                required
                            />
                        </div>

                        <x-admin-form-error for="buildingId" />
                    </div>

                    <div>
                        <x-admin-form-label for="cs_id">
                            Espacio comercial
                        </x-admin-form-label>

                        <div class="mt-1">
                            <x-select-search
                                id="cs_id"
                                name="csId"
                                :options="[]"
                                :value="old('csId')"
                                placeholder="Primero selecciona un edificio..."
                                search-placeholder="Buscar espacio..."
                                required
                                disabled
                            />
                        </div>

                        <p id="spaces-message" class="mt-1 text-xs text-gray-500"></p>

                        <x-admin-form-error for="csId" />
                    </div>

                </div>

                {{-- Fechas --}}
                <div class="mt-6">

                    <h3 class="mb-4 text-sm font-semibold text-gray-800">
                        Vigencia del contrato
                    </h3>

                    <div class="grid gap-5 sm:grid-cols-3">

                        <div>
                            <x-admin-form-label for="cont_signature_date">
                                Fecha de firma
                            </x-admin-form-label>

                            <x-admin-form-input
                                type="date"
                                id="cont_signature_date"
                                name="contSignatureDate"
                                :value="old('contSignatureDate')"
                                required
                            />

                            <x-admin-form-error for="contSignatureDate" />
                        </div>

                        <div>
                            <x-admin-form-label for="cont_start_date">
                                Fecha de inicio
                            </x-admin-form-label>

                            <x-admin-form-input
                                type="date"
                                id="cont_start_date"
                                name="contStartDate"
                                :value="old('contStartDate')"
                                required
                            />

                            <x-admin-form-error for="contStartDate" />
                        </div>

                        <div>
                            <x-admin-form-label for="cont_end_date">
                                Fecha de culminación
                            </x-admin-form-label>

                            <x-admin-form-input
                                type="date"
                                id="cont_end_date"
                                name="contEndDate"
                                :value="old('contEndDate')"
                                required
                            />

                            <x-admin-form-error for="contEndDate" />
                        </div>

                    </div>
                </div>

                {{-- Importes --}}
                <div class="mt-6">

                    <h3 class="mb-4 text-sm font-semibold text-gray-800">
                        Condiciones económicas
                    </h3>

                    <div class="grid gap-5 sm:grid-cols-3">

                        <div>
                            <x-admin-form-label for="rent_amount">
                                Alquiler mensual
                            </x-admin-form-label>

                            <x-admin-form-input
                                type="number"
                                step="0.01"
                                min="0.01"
                                id="rent_amount"
                                name="rentAmount"
                                :value="old('rentAmount')"
                                placeholder="0.00"
                                required
                            />

                            <x-admin-form-error for="rentAmount" />
                        </div>

                        <div>
                            <x-admin-form-label for="service-amount-input">
                                Servicios mensuales
                            </x-admin-form-label>

                            <input
                                type="text"
                                id="service-amount-input"
                                value="0.00"
                                readonly
                                class="mt-1 block w-full rounded-lg border border-gray-200 bg-gray-100 px-3 py-2.5 text-sm text-gray-700"
                            />
                        </div>

                        <div>
                            <x-admin-form-label for="total-amount-display">
                                Total mensual
                            </x-admin-form-label>

                            <input
                                type="text"
                                id="total-amount-display"
                                value="0.00"
                                readonly
                                class="mt-1 block w-full rounded-lg border border-sky-200 bg-sky-50 px-3 py-2.5 text-sm font-bold text-sky-700"
                            />

                            <input
                                type="hidden"
                                id="cont_monthly_amount"
                                name="contMonthlyAmount"
                                value="{{ old('contMonthlyAmount', '0.00') }}"
                            />

                            <x-admin-form-error for="contMonthlyAmount" />
                        </div>

                        <div>
                            <x-admin-form-label for="cont_guarantee_amount">
                                Garantía
                            </x-admin-form-label>

                            <x-admin-form-input
                                type="number"
                                step="0.01"
                                min="0"
                                id="cont_guarantee_amount"
                                name="contGuaranteeAmount"
                                :value="old('contGuaranteeAmount')"
                                placeholder="0.00"
                                required
                            />

                            <x-admin-form-error for="contGuaranteeAmount" />
                        </div>

                    </div>

                    <div class="mt-4 rounded-lg border border-gray-200 bg-gray-50 p-3">

                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-calendar-days text-sky-600"></i>

                            <p class="text-sm font-semibold text-gray-800">
                                Fecha de pago
                            </p>
                        </div>

                        <p class="mt-1 text-sm text-gray-600">
                            Los pagos mensuales vencen el último día de cada mes.
                        </p>

                        <input
                            type="hidden"
                            name="contPaymentDay"
                            value="31"
                        >

                    </div>

                </div>

                {{-- Documento --}}
                <div class="mt-6">

                    <x-admin-form-label for="cont_document_path">
                        Documento del contrato (PDF o imagen)
                    </x-admin-form-label>

                    <input
                        type="file"
                        id="cont_document_path"
                        name="contDocument"
                        accept=".pdf,.jpg,.jpeg,.png"
                        required
                        class="mt-1 block w-full cursor-pointer rounded-lg border border-gray-300 bg-white text-sm text-gray-700 file:mr-4 file:cursor-pointer file:border-0 file:bg-sky-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-sky-700 hover:file:bg-sky-100"
                    />

                    <p class="mt-1 text-xs text-gray-500">
                        Formatos permitidos: PDF, JPG o PNG.
                    </p>

                    <x-admin-form-error for="contDocument" />

                </div>

                {{-- Observaciones --}}
                <div class="mt-5">

                    <x-admin-form-label for="cont_observations">
                        Observaciones
                    </x-admin-form-label>

                    <textarea
                        id="cont_observations"
                        name="contObservations"
                        rows="3"
                        placeholder="Cláusulas adicionales, notas de entrega o detalles del acuerdo..."
                        class="mt-1 block w-full rounded-lg border border-sky-200 bg-white px-3 py-2.5 text-sm text-gray-900 placeholder:text-gray-400 focus:border-sky-500 focus:outline-none"
                    >{{ old('contObservations') }}</textarea>

                    <x-admin-form-error for="contObservations" />

                </div>

                {{-- Acciones --}}
                <div class="mt-6 flex flex-col-reverse gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-end">

                    <a href="{{ route('admin.contracts.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                        Cancelar
                    </a>

                    <x-admin-button type="submit">
                        Guardar contrato
                    </x-admin-button>

                </div>

            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            const buildingInput = document.getElementById('building_id');
            const spaceInput = document.getElementById('cs_id');

            const rentInput = document.getElementById('rent_amount');
            const monthlyInput = document.getElementById('cont_monthly_amount');

            const serviceInput = document.getElementById('service-amount-input');
            const totalDisplay = document.getElementById('total-amount-display');

            const spacesMessage = document.getElementById('spaces-message');

            const spaceWrapper = spaceInput?.closest('[data-select-search]');

            const buildings = @json($building);

            const oldSpaceId = @json((string) old('csId', ''));
            const oldRent = @json(old('rentAmount', ''));

            const buildingAmounts = Object.fromEntries(
                buildings.map(building => [
                    String(building.bui_slug),
                    Number(building.bui_service_amount || 0)
                ])
            );

            const urlTemplate = @json(
                route('admin.contracts.get-commercial-spaces', [
                    'building' => '__SLUG__'
                ])
            );

            let controller = null;
            let currentServiceAmount = 0;

            const setSpaceState = (payload) => {
                if (typeof spaceWrapper?._reloadSelectSearch !== 'function') {
                    return;
                }

                spaceWrapper._reloadSelectSearch(payload);
            };

            const formatAmount = (amount) => {
                return Number(amount).toFixed(2);
            };

            const updateAmounts = () => {

                const rent = Number(rentInput.value || 0);
                const total = rent + currentServiceAmount;

                serviceInput.value = formatAmount(currentServiceAmount);
                totalDisplay.value = formatAmount(total);
                monthlyInput.value = formatAmount(total);
            };

            const loadSpaces = async (buildingSlug, selectedId = '') => {

                if (controller) {
                    controller.abort();
                }

                currentServiceAmount = buildingAmounts[buildingSlug] ?? 0;
                updateAmounts();

                if (!buildingSlug) {

                    currentServiceAmount = 0;
                    updateAmounts();

                    setSpaceState({
                        options: [],
                        value: '',
                        label: 'Primero selecciona un edificio...',
                        placeholder: 'Primero selecciona un edificio...',
                        disabled: true,
                        clearable: false
                    });

                    spacesMessage.textContent = '';

                    return;
                }

                setSpaceState({
                    options: [],
                    value: '',
                    label: 'Cargando espacios...',
                    disabled: true,
                    clearable: false
                });

                spacesMessage.textContent = 'Consultando espacios disponibles...';
                spacesMessage.className = 'mt-1 text-xs text-blue-600';

                controller = new AbortController();

                try {

                    const url = urlTemplate.replace(
                        '__SLUG__',
                        encodeURIComponent(buildingSlug)
                    );

                    const response = await fetch(url, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        signal: controller.signal
                    });

                    if (!response.ok) {
                        throw new Error('No se pudieron cargar los espacios.');
                    }

                    const spaces = await response.json();

                    if (!Array.isArray(spaces) || spaces.length === 0) {

                        setSpaceState({
                            options: [],
                            value: '',
                            label: 'Sin espacios disponibles',
                            placeholder: 'Sin espacios disponibles',
                            disabled: true,
                            clearable: false
                        });

                        spacesMessage.textContent =
                            'Este edificio no tiene espacios disponibles.';

                        spacesMessage.className = 'mt-1 text-xs text-amber-600';

                        return;
                    }

                    const options = spaces.map(space => ({
                        value: String(space.cs_id),
                        label: `${space.cs_code} · Piso ${space.cs_floor}`
                    }));

                    const matched = options.find(
                        option => option.value === String(selectedId)
                    );

                    setSpaceState({
                        options,
                        value: matched ? matched.value : '',
                        label: matched ? matched.label : 'Selecciona un espacio...',
                        placeholder: 'Selecciona un espacio...',
                        disabled: false,
                        clearable: true
                    });

                    spacesMessage.textContent =
                        `${spaces.length} espacio(s) disponible(s).`;

                    spacesMessage.className = 'mt-1 text-xs text-green-600';

                } catch (error) {

                    if (error.name === 'AbortError') return;

                    setSpaceState({
                        options: [],
                        value: '',
                        label: 'Error al cargar espacios',
                        disabled: true,
                        clearable: false
                    });

                    spacesMessage.textContent = error.message;
                    spacesMessage.className = 'mt-1 text-xs text-red-600';

                } finally {

                    controller = null;
                }
            };

            buildingInput?.addEventListener('change', () => {
                loadSpaces(buildingInput.value);
            });

            rentInput?.addEventListener('input', updateAmounts);

            // Recuperar datos si falla la validación.
            if (oldRent !== '') {
                rentInput.value = oldRent;
            }

            if (buildingInput?.value) {
                loadSpaces(buildingInput.value, oldSpaceId);
            } else {
                updateAmounts();
            }

        });
    </script>

</x-admin-layout>