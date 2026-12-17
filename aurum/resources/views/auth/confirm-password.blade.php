@extends('layouts.guest')

@section('title', 'Подтверждение пароля — AURUM')

@section('guest-content')
    <div class="label-caps text-center">Безопасность</div>
    <h1 class="mt-2 text-center font-display text-3xl font-light">Подтвердите пароль</h1>
    <p class="mt-4 text-center text-sm text-muted">Защищённая зона. Введите пароль, чтобы продолжить.</p>
    <form method="POST" action="{{ route('password.confirm') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <x-input-label for="password" :value="__('Пароль')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <x-primary-button>Подтвердить</x-primary-button>
    </form>
@endsection
