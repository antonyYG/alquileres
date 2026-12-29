@props(['to'])

@error($to)
    <div {{ $attributes->merge(['class' => 'invalid-feedback d-block text-red-600']) }}>
        {{ $message }}
    </div>
@enderror
