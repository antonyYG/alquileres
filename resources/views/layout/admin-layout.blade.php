<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <title>{{ $title ?? 'Administración' }} | Alquileres</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50">
    <x-admin.nav />
    <x-admin.sidebar />

    <div class="p-4 sm:ml-64 mt-14">
        <div class="rounded-lg border border-dashed border-gray-200 p-4">
            {{ $slot }}
        </div>
    </div>

    @if (session('success'))
        <x-admin-alert type="success" title="Listo" class="fixed bottom-4 right-4 z-[100] mb-0 w-[calc(100%-2rem)] max-w-md shadow-xl">
            {{ session('success') }}
        </x-admin-alert>
    @elseif (session('error'))
        <x-admin-alert type="error" title="No se pudo completar" class="fixed bottom-4 right-4 z-[100] mb-0 w-[calc(100%-2rem)] max-w-md shadow-xl">
            {{ session('error') }}
        </x-admin-alert>
    @elseif ($errors->any())
        <x-admin-alert type="error" title="Revisa el formulario" class="fixed bottom-4 right-4 z-[100] mb-0 w-[calc(100%-2rem)] max-w-md shadow-xl">
            Corrige los campos marcados y vuelve a intentarlo.
        </x-admin-alert>
    @endif
</body>

</html>
