<header>
    <h2 class="font-display text-2xl">Личные данные</h2>
    <p class="mt-1 text-sm text-muted">Имя и email аккаунта.</p>
</header>
<form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
    @csrf
    @method('patch')
    <div>
        <x-input-label for="name" :value="__('Имя')" />
        <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" required autofocus autocomplete="name" />
        <x-input-error class="mt-2" :messages="$errors->get('name')" />
    </div>
    <div>
        <x-input-label for="email" :value="__('Email')" />
        <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required autocomplete="username" />
        <x-input-error class="mt-2" :messages="$errors->get('email')" />
    </div>
    <div class="flex items-center gap-4">
        <x-primary-button class="!w-auto">Сохранить</x-primary-button>
        @if (session('status') === 'profile-updated')
            <span class="text-sm text-accent">Сохранено</span>
        @endif
    </div>
</form>
@if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
    <div class="mt-6 border border-yellow-900/40 bg-yellow-950/20 px-4 py-3 text-sm text-yellow-500">
        Email не подтверждён.
        <form method="POST" action="{{ route('verification.send') }}" class="inline">
            @csrf
            <button class="underline transition hover:text-accent">Отправить ссылку повторно</button>
        </form>
    </div>
@endif
