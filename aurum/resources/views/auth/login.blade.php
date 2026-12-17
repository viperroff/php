@extends('layouts.guest')

@section('title', 'Вход — AURUM')

@section('guest-content')
    <div class="label-caps text-center">Вход в клуб</div>
    <h1 class="mt-2 text-center font-display text-3xl font-light">С возвращением</h1>
    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="password" :value="__('Пароль')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <label class="flex items-center gap-2 text-sm text-muted">
            <input type="checkbox" name="remember" class="border-line bg-surface accent-[#C6A15B]"> Запомнить меня
        </label>
        <x-primary-button>Войти</x-primary-button>
        <div class="flex items-center justify-between text-sm">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-muted transition hover:text-accent">Забыли пароль?</a>
            @endif
            <a href="{{ route('register') }}" class="text-muted transition hover:text-accent">Регистрация</a>
        </div>
    </form>
@endsection
