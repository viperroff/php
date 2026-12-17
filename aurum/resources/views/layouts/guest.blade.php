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
</head>
<body class="min-h-screen bg-ink font-sans text-white antialiased">
    <div class="container-x flex min-h-screen flex-col justify-center py-16">
        <a href="{{ route('home') }}" class="mx-auto font-display text-2xl tracking-[0.35em] text-accent">AURUM</a>
        <div class="mx-auto mt-10 w-full max-w-md border border-line bg-surface p-8 sm:p-10">
            @yield('guest-content')
        </div>
    </div>
</body>
</html>
