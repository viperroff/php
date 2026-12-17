@extends('layouts.guest')

@section('title', 'Регистрация — AURUM')

@section('guest-content')
    <div class="label-caps text-center">Членство</div>
    <h1 class="mt-2 text-center font-display text-3xl font-light">Регистрация</h1>
    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <x-input-label for="name" :value="__('Имя')" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="password" :value="__('Пароль')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="password_confirmation" :value="__('Повторите пароль')" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>
        <x-primary-button>Создать аккаунт</x-primary-button>
        <div class="text-center text-sm">
            <a href="{{ route('login') }}" class="text-muted transition hover:text-accent">Уже есть аккаунт? Войти</a>
        </div>
    </form>
@endsection
