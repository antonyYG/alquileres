@props([
    'id',
    'title',
    'description' => 'Actualiza el dato y guarda los cambios.',
])

<dialog id="{{ $id }}" aria-labelledby="{{ $id }}-title" {{ $attributes->merge(['class' => 'm-auto w-[calc(100%-2rem)] max-w-lg rounded-xl border border-sky-200 bg-white p-0 text-gray-900 shadow-2xl backdrop:bg-slate-950/50']) }}>
    <div class="flex items-start justify-between gap-4 border-b border-gray-100 px-5 py-4">
        <div>
            <h2 id="{{ $id }}-title" class="text-lg font-semibold">{{ $title }}</h2>
            <p class="mt-1 text-sm text-gray-500">{{ $description }}</p>
        </div>
        <button type="button" data-modal-close aria-label="Cerrar" class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-300">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </div>

    {{ $slot }}
</dialog>
