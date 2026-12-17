<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AURUM — бронирование премиальных автомобилей')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600|fraunces:300,400,500,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-ink font-sans text-white antialiased">
    <x-navigation />
    <main>{{ $slot ?? '' }}@yield('content')</main>
    <footer class="mt-24 border-t border-line">
        <div class="container-x flex flex-col items-center justify-between gap-4 py-10 sm:flex-row">
            <span class="font-display text-lg tracking-widest">AURUM</span>
            <span class="label-caps">© {{ date('Y') }} AURUM — клуб аренды премиальных автомобилей</span>
        </div>
    </footer>
    @livewireScripts
</body>
</html>
