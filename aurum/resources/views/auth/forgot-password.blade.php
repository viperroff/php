@extends('layouts.guest')

@section('title', 'Сброс пароля — AURUM')

@section('guest-content')
    <div class="label-caps text-center">Восстановление</div>
    <h1 class="mt-2 text-center font-display text-3xl font-light">Сброс пароля</h1>
    <p class="mt-4 text-center text-sm text-muted">Укажите email — отправим ссылку для сброса.</p>
    <x-auth-session-status class="mt-4" :status="session('status')" />
    <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <x-primary-button>Отправить ссылку</x-primary-button>
    </form>
@endsection
