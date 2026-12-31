@props([
    'id' => null,
    'name' => null,
    'options' => [],
    'optionValue' => null,
    'optionLabel' => null,
    'value' => null,
    'placeholder' => 'Seleccionar opción...',
    'searchPlaceholder' => 'Buscar...',
    'required' => false,
    'disabled' => false,
])

@php
    $selectedValue = (string) ($name ? old($name, $value) :$value);

    $normalizedOptions = collect($options)->map(function ($item,$key) use ($optionValue,$optionLabel) {
        if (is_object($item)) {$val = $optionValue ? data_get($item, $optionValue) :$key;
            $lbl = $optionLabel ? data_get($item, $optionLabel) : (string)$item;

            return ['value' => (string) $val, 'label' => (string)$lbl];
        }

        if (is_array($item)) {$val = $optionValue ? ($item[$optionValue] ?? $key) : ($item['value'] ?? $item['id'] ?? $key);$lbl = $optionLabel ? ($item[$optionLabel] ?? '') : ($item['label'] ?? $item['name'] ?? reset($item));

            return ['value' => (string) $val, 'label' => (string)$lbl];
        }

        return ['value' => (string) $key, 'label' => (string)$item];
    })->values();

    $selectedOption = $normalizedOptions->firstWhere('value',$selectedValue);
    $selectedLabel =$selectedOption['label'] ?? '';
@endphp

<div
    class="relative w-full"
    data-select-search
    data-placeholder="{{ $placeholder }}"
    data-options='@json($normalizedOptions)'
>
    {{-- Input oculto que se envía en el formulario --}}
    <input
        type="hidden"
        @if ($id ?? $name) id="{{ $id ?? $name }}" @endif
        @if ($name) name="{{ $name }}" @endif
        value="{{ $selectedValue }}"
        data-ss-value
        @if ($required) required @endif
        @if ($disabled) disabled @endif
    >

    {{-- Botón principal --}}
    <button
        type="button"
        data-ss-trigger
        @if ($disabled) disabled @endif
        {{ $attributes->merge([
            'class' => 'flex w-full items-center justify-between rounded-lg border border-sky-200 bg-white px-3 py-2.5 text-left text-sm text-gray-900 shadow-sm focus:border-sky-500 focus:outline-none focus:ring-0 ' .
                ($disabled ? 'cursor-not-allowed bg-gray-50 text-gray-400' : '')
        ]) }}
    >
        <span data-ss-label class="truncate {{ $selectedLabel ? 'text-gray-900' : 'text-gray-400' }}">
            {{ $selectedLabel ?: $placeholder }}
        </span>

        <div class="ml-2 flex items-center gap-1.5">
            {{-- Botón limpiar --}}
            <span
                data-ss-clear
                title="Limpiar"
                class="{{ $selectedValue !== '' && !$disabled ? '' : 'hidden' }} cursor-pointer text-gray-400 hover:text-gray-600"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </span>

            {{-- Flecha --}}
            <svg data-ss-arrow class="h-4 w-4 text-gray-400 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </div>
    </button>

    {{-- Dropdown --}}
    <div
        data-ss-dropdown
        class="absolute z-50 mt-1 hidden w-full overflow-hidden rounded-lg border border-sky-200 bg-white shadow-lg"
    >
        {{-- Buscador --}}
        <div class="border-b border-sky-100 p-2">
            <input
                type="text"
                data-ss-search
                placeholder="{{ $searchPlaceholder }}"
                class="block w-full rounded-md border border-sky-200 bg-white px-2.5 py-1.5 text-sm text-gray-900 placeholder:text-gray-400 focus:border-sky-500 focus:outline-none focus:ring-0"
            >
        </div>

        {{-- Lista de opciones --}}
        <ul data-ss-list class="max-h-60 overflow-y-auto py-1 text-sm text-gray-900"></ul>

        {{-- Sin resultados --}}
        <div data-ss-empty class="hidden px-3 py-2 text-center text-sm text-gray-400">
            No se encontraron resultados
        </div>
    </div>
</div>

@once
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const initSelectSearch = (wrapper) => {
                if (wrapper.dataset.ssInitialized) return;
                wrapper.dataset.ssInitialized = '1';

                let currentOptions = JSON.parse(wrapper.dataset.options || '[]');
                let currentPlaceholder = wrapper.dataset.placeholder || 'Seleccionar opción...';

                const hiddenInput = wrapper.querySelector('[data-ss-value]');
                const trigger = wrapper.querySelector('[data-ss-trigger]');
                const labelEl = wrapper.querySelector('[data-ss-label]');
                const clearBtn = wrapper.querySelector('[data-ss-clear]');
                const arrow = wrapper.querySelector('[data-ss-arrow]');
                const dropdown = wrapper.querySelector('[data-ss-dropdown]');
                const searchInput = wrapper.querySelector('[data-ss-search]');
                const list = wrapper.querySelector('[data-ss-list]');
                const emptyState = wrapper.querySelector('[data-ss-empty]');

                let isOpen = false;

                const renderOptions = (term = '') => {
                    const normalizedTerm = term.trim().toLowerCase();
                    const filtered = normalizedTerm
                        ? currentOptions.filter(o => String(o.label).toLowerCase().includes(normalizedTerm))
                        : currentOptions;

                    list.innerHTML = '';

                    if (filtered.length === 0) {
                        emptyState.classList.remove('hidden');
                        return;
                    }

                    emptyState.classList.add('hidden');

                    filtered.forEach(option => {
                        const isSelected = String(hiddenInput.value) === String(option.value);
                        const li = document.createElement('li');
                        li.className = `flex cursor-pointer items-center justify-between px-3 py-2 hover:bg-sky-50 ${
                            isSelected ? 'bg-sky-50 font-medium text-sky-700' : ''
                        }`;

                        const textSpan = document.createElement('span');
                        textSpan.className = 'truncate';
                        textSpan.textContent = option.label;
                        li.appendChild(textSpan);

                        if (isSelected) {
                            li.insertAdjacentHTML(
                                'beforeend',
                                '<svg class="h-4 w-4 shrink-0 text-sky-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>'
                            );
                        }

                        li.addEventListener('click', () => selectOption(option));
                        list.appendChild(li);
                    });
                };

                const openDropdown = () => {
                    if (trigger.disabled) return;

                    document.querySelectorAll('[data-select-search]').forEach(other => {
                        if (other !== wrapper && typeof other._closeSelectSearch === 'function') {
                            other._closeSelectSearch();
                        }
                    });

                    isOpen = true;
                    dropdown.classList.remove('hidden');
                    arrow.classList.add('rotate-180');
                    renderOptions(searchInput.value);
                    searchInput.focus();
                };

                const closeDropdown = () => {
                    isOpen = false;
                    dropdown.classList.add('hidden');
                    arrow.classList.remove('rotate-180');
                };

                const selectOption = (option) => {
                    hiddenInput.value = String(option.value);
                    labelEl.textContent = option.label;
                    labelEl.classList.remove('text-gray-400');
                    labelEl.classList.add('text-gray-900');
                    if (!trigger.disabled) {
                        clearBtn.classList.remove('hidden');
                    }
                    searchInput.value = '';
                    closeDropdown();

                    hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
                };

                const clearSelection = () => {
                    if (trigger.disabled) return;

                    hiddenInput.value = '';
                    labelEl.textContent = currentPlaceholder;
                    labelEl.classList.remove('text-gray-900');
                    labelEl.classList.add('text-gray-400');
                    clearBtn.classList.add('hidden');
                    searchInput.value = '';
                    renderOptions('');

                    hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
                };

                wrapper._closeSelectSearch = closeDropdown;

                wrapper._reloadSelectSearch = ({
                    options = null,
                    value = null,
                    label = null,
                    placeholder = null,
                    disabled = null,
                    clearable = null,
                } = {}) => {
                    if (Array.isArray(options)) {
                        currentOptions = options;
                        wrapper.dataset.options = JSON.stringify(options);
                    }
                    if (placeholder !== null) {
                        currentPlaceholder = placeholder;
                        wrapper.dataset.placeholder = placeholder;
                    }
                    if (value !== null) {
                        hiddenInput.value = String(value);
                    }
                    if (disabled !== null) {
                        trigger.disabled = Boolean(disabled);
                        hiddenInput.disabled = Boolean(disabled);
                        trigger.classList.toggle('cursor-not-allowed', Boolean(disabled));
                        trigger.classList.toggle('bg-gray-50', Boolean(disabled));
                        trigger.classList.toggle('text-gray-400', Boolean(disabled));
                        if (disabled) {
                            closeDropdown();
                        }
                    }

                    const hasValue = hiddenInput.value !== '';
                    labelEl.textContent = label !== null ? label : (hasValue ? labelEl.textContent : currentPlaceholder);
                    labelEl.classList.toggle('text-gray-900', hasValue && !trigger.disabled);
                    labelEl.classList.toggle('text-gray-400', !hasValue || trigger.disabled);

                    const showClear = clearable !== null
                        ? (Boolean(clearable) && hasValue && !trigger.disabled)
                        : (hasValue && !trigger.disabled);
                    clearBtn.classList.toggle('hidden', !showClear);

                    searchInput.value = '';
                    renderOptions('');
                };

                trigger.addEventListener('click', () => {
                    isOpen ? closeDropdown() : openDropdown();
                });

                clearBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    clearSelection();
                });

                searchInput.addEventListener('input', (e) => {
                    renderOptions(e.target.value);
                });

                searchInput.addEventListener('click', (e) => e.stopPropagation());

                document.addEventListener('click', (e) => {
                    if (isOpen && !wrapper.contains(e.target)) {
                        closeDropdown();
                    }
                });

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && isOpen) {
                        closeDropdown();
                    }
                });
            };

            document.querySelectorAll('[data-select-search]').forEach(initSelectSearch);
        });
    </script>
@endonce