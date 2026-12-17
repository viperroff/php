<header>
    <h2 class="font-display text-2xl">Смена пароля</h2>
    <p class="mt-1 text-sm text-muted">Используйте длинный случайный пароль.</p>
</header>
<form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
    @csrf
    @method('put')
    <div>
        <x-input-label for="update_password_current_password" :value="__('Текущий пароль')" />
        <x-text-input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" />
        <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="update_password_password" :value="__('Новый пароль')" />
        <x-text-input id="update_password_password" name="password" type="password" autocomplete="new-password" />
        <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="update_password_password_confirmation" :value="__('Повторите пароль')" />
        <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" />
        <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
    </div>
    <div class="flex items-center gap-4">
        <x-primary-button class="!w-auto">Сохранить</x-primary-button>
        @if (session('status') === 'password-updated')
            <span class="text-sm text-accent">Сохранено</span>
        @endif
    </div>
</form>
