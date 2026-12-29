<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">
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
</body>

</html>
