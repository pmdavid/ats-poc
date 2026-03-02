<!DOCTYPE html>
<html lang="es">
<script src="https://cdn.tailwindcss.com"></script>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'ATS AI PoC' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50 min-h-screen">
<nav class="bg-indigo-700 text-white shadow-lg p-4 mb-8">
    <div class="container mx-auto flex justify-between items-center">
        <span class="font-bold text-xl tracking-tight">🚀 ATS AI (PoC) </span>
        <div class="space-x-4">
            <a href="/" class="hover:underline">Postular</a>
            <a href="/applications" class="hover:underline">Ver Candidatos</a>
        </div>
    </div>
</nav>

<main class="container mx-auto px-4">
    {{ $slot }} </main>

@livewireScripts
</body>
</html>
