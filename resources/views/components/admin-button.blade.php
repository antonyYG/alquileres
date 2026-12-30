@props([
    'type' => 'button',
    'variant' => 'primary',
])

@php
    $variants = [
        'primary' => 'border border-sky-700 bg-slate-900 text-white hover:bg-slate-800 focus:ring-gray-300',
        'secondary' => 'border border-sky-200 bg-white text-gray-700 hover:bg-gray-50 focus:ring-gray-200',
        'danger' => 'border border-red-300 bg-white text-red-700 hover:bg-red-50 focus:ring-red-200',
    ];
    $variantClasses = $variants[$variant] ?? $variants['primary'];
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => "inline-flex cursor-pointer items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-4 disabled:cursor-not-allowed disabled:opacity-60 {$variantClasses}"]) }}>
    {{ $slot }}
</button>
