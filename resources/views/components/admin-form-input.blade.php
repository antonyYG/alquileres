@props([
    'type' => 'text',
    'id' => null,
    'name' => null,
    'value' => null,
])

<input
    type="{{ $type }}"
    @if ($id ?? $name) id="{{ $id ?? $name }}" @endif
    @if ($name) name="{{ $name }}" @endif
    @if (! is_null($value)) value="{{ old($name, $value) }}" @elseif ($name) value="{{ old($name) }}" @endif
    {{ $attributes->merge(['class' => 'block w-full rounded-lg border border-sky-200 bg-white px-3 py-2.5 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-sky-500 focus:outline-none focus:ring-0']) }}
>
