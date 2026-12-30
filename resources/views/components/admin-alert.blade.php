@props([
    'type' => 'info',
    'title' => null,
    'dismissible' => true,
])

@php
    $id = 'admin-alert-' . \Illuminate\Support\Str::uuid();

    $styles = [
        'info' => [
            'container' => 'border-sky-300 bg-sky-50 text-sky-900',
            'button' => 'hover:bg-sky-100 focus:ring-sky-300',
            'timer' => 'bg-sky-600',
            'label' => 'Información',
        ],
        'success' => [
            'container' => 'border-emerald-300 bg-emerald-50 text-emerald-900',
            'button' => 'hover:bg-emerald-100 focus:ring-emerald-300',
            'timer' => 'bg-emerald-600',
            'label' => 'Éxito',
        ],
        'warning' => [
            'container' => 'border-amber-300 bg-amber-50 text-amber-900',
            'button' => 'hover:bg-amber-100 focus:ring-amber-300',
            'timer' => 'bg-amber-500',
            'label' => 'Advertencia',
        ],
        'error' => [
            'container' => 'border-red-300 bg-red-50 text-red-900',
            'button' => 'hover:bg-red-100 focus:ring-red-300',
            'timer' => 'bg-red-600',
            'label' => 'Error',
        ],
    ];

    $style = $styles[$type] ?? $styles['info'];
@endphp

<div id="{{ $id }}" role="alert" data-admin-alert data-duration="5000" {{ $attributes->merge(['class' => "mb-4 flex items-start overflow-hidden border-t-4 p-4 text-sm sm:items-center {$style['container']}"]) }}>
    <div aria-hidden="true" class="admin-alert-countdown absolute inset-x-0 top-0 h-1 {{ $style['timer'] }}"></div>

    <svg class="mt-0.5 h-4 w-4 shrink-0 md:mt-0" aria-hidden="true" viewBox="0 0 24 24" fill="none">
        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11h2v5m-2 0h4m-2.592-8.5h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
    </svg>

    <span class="sr-only">{{ $style['label'] }}</span>

    <div class="ms-2 min-w-0 flex-1">
        @if ($title)
            <p class="font-semibold">{{ $title }}</p>
        @endif
        <div>{{ $slot }}</div>
    </div>

    @if ($dismissible)
        <button type="button" data-admin-alert-dismiss aria-label="Cerrar alerta" class="ms-auto inline-flex h-8 w-8 shrink-0 items-center justify-center rounded focus:outline-none focus:ring-2 {{ $style['button'] }}">
            <span class="sr-only">Cerrar</span>
            <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 18 12-12M18 18 6 6" />
            </svg>
        </button>
    @endif
</div>
