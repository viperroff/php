<header>
    <h2 class="font-display text-2xl text-red-400">Удаление аккаунта</h2>
    <p class="mt-1 text-sm text-muted">Действие необратимо, бронирования будут удалены.</p>
</header>
<x-danger-button class="mt-6 !w-auto" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">Удалить аккаунт</x-danger-button>
<x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
    <form method="post" action="{{ route('profile.destroy') }}" class="p-2">
        @csrf
        @method('delete')
        <h2 class="font-display text-2xl">Удалить аккаунт?</h2>
        <p class="mt-2 text-sm text-muted">Введите пароль для подтверждения.</p>
        <div class="mt-6">
            <x-input-label for="password" value="{{ __('Пароль') }}" class="sr-only" />
            <x-text-input id="password" name="password" type="password" placeholder="{{ __('Пароль') }}" />
            <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
        </div>
        <div class="mt-6 flex justify-end gap-3">
            <x-secondary-button x-on:click="$dispatch('close')">Отмена</x-secondary-button>
            <x-danger-button class="!w-auto">Удалить</x-danger-button>
        </div>
    </form>
</x-modal>
