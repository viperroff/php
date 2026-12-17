@extends('layouts.guest')

@section('title', 'Подтверждение email — AURUM')

@section('guest-content')
    <div class="label-caps text-center">Почта</div>
    <h1 class="mt-2 text-center font-display text-3xl font-light">Подтвердите email</h1>
    <p class="mt-4 text-center text-sm text-muted">Ссылка отправлена на {{ auth()->user()->email }}</p>
    @if (session('status') == 'verification-link-sent')
        <p class="mt-4 text-center text-sm text-accent">Новая ссылка отправлена.</p>
    @endif
    <div class="mt-8 space-y-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>Отправить ещё раз</x-primary-button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-secondary-button>Выйти</x-secondary-button>
        </form>
    </div>
@endsection
