<x-admin-modal id="edit-building-{{ $building->bui_id }}" title="Editar {{ $building->bui_name }}">
    <form data-loading-form action="{{ route('admin.buildings.update', $building) }}" method="POST" class="space-y-5 p-5">
        @csrf
        @method('PUT')

        <div>
            <x-admin-form-label for="buiServiceAmount-{{ $building->bui_id }}">Servicio base (S/)</x-admin-form-label>
            <x-admin-form-input type="number" id="buiServiceAmount-{{ $building->bui_id }}" name="buiServiceAmount" :value="$building->bui_service_amount" min="0" step="0.01" required />
            <x-admin-form-error for="buiServiceAmount" />
        </div>

        <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
            <button type="button" data-modal-close class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-4 focus:ring-gray-200">
                Cancelar
            </button>
            <x-admin-button type="submit" data-loading-submit>
                <span data-button-label>Guardar cambios</span>
                <span class="hidden" data-button-loading-label>Guardando...</span>
                <i class="fa-solid fa-spinner fa-spin hidden" aria-hidden="true" data-button-spinner></i>
            </x-admin-button>
        </div>
    </form>
</x-admin-modal>
