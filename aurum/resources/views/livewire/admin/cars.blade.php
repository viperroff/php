<section class="container-x py-16">
    <div class="flex flex-wrap items-end justify-between gap-6">
        <div>
            <div class="label-caps">Админка</div>
            <h1 class="mt-3 font-display text-5xl font-light">Парк автомобилей</h1>
        </div>
        <button wire:click="create" class="border border-accent bg-accent px-6 py-3 text-[12px] uppercase tracking-[0.2em] text-ink transition hover:bg-[#D5B36E]">Добавить автомобиль</button>
    </div>

    @if ($showForm)
        <div class="mt-10 border border-line bg-surface p-8">
            <h2 class="font-display text-2xl">{{ $editingId ? 'Изменение' : 'Новый автомобиль' }}</h2>
            <form wire:submit="save" class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="label-caps">Бренд</label>
                    <select wire:model="brandId" class="input-dark mt-2">
                        <option value="">Выберите бренд</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                        @endforeach
                    </select>
                    @error('brandId') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label-caps">Модель</label>
                    <input type="text" wire:model="model" class="input-dark mt-2">
                    @error('model') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label-caps">Тип кузова</label>
                    <input type="text" wire:model="bodyType" class="input-dark mt-2" placeholder="Седан, SUV, Купе…">
                    @error('bodyType') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label-caps">Год</label>
                    <input type="number" wire:model="year" class="input-dark mt-2">
                    @error('year') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label-caps">Мощность, л.с.</label>
                    <input type="number" wire:model="powerHp" class="input-dark mt-2">
                    @error('powerHp') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label-caps">Тариф, ₽ / сутки</label>
                    <input type="number" wire:model="pricePerDay" class="input-dark mt-2">
                    @error('pricePerDay') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>
                <label class="flex items-center gap-3 text-sm text-muted sm:col-span-2 lg:col-span-3">
                    <input type="checkbox" wire:model="isAvailable" class="border-line bg-surface accent-[#C6A15B]"> Доступен для бронирования
                </label>
                <div class="flex gap-4 sm:col-span-2 lg:col-span-3">
                    <button type="submit" class="border border-accent bg-accent px-8 py-3 text-[12px] uppercase tracking-[0.2em] text-ink transition hover:bg-[#D5B36E]">Сохранить</button>
                    <button type="button" wire:click="$set('showForm', false)" class="border border-line px-8 py-3 text-[12px] uppercase tracking-[0.2em] text-muted transition hover:border-accent hover:text-accent">Отмена</button>
                </div>
            </form>
        </div>
    @endif

    <div class="mt-10 flex items-center justify-between gap-6">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Поиск по модели или бренду" class="input-dark max-w-sm">
        <div class="label-caps">{{ $cars->total() }} машин</div>
    </div>
    <div class="mt-6 overflow-x-auto border border-line">
        <table class="w-full text-sm">
            <thead><tr class="border-b border-line bg-surface text-left">
                <th class="label-caps px-6 py-4 font-normal">Автомобиль</th><th class="label-caps px-6 py-4 font-normal">Год</th>
                <th class="label-caps px-6 py-4 font-normal text-right">Тариф</th><th class="label-caps px-6 py-4 font-normal text-center">В прокате</th>
                <th class="label-caps px-6 py-4 font-normal text-right">Действия</th>
            </tr></thead>
            <tbody>
                @foreach ($cars as $car)
                    <tr class="border-b border-line/60" wire:key="row-{{ $car->id }}">
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $car->brand->name }} {{ $car->model }}</div>
                            <div class="text-xs text-muted">{{ $car->body_type }} · {{ $car->power_hp }} л.с.</div>
                        </td>
                        <td class="px-6 py-4 text-muted">{{ $car->year }}</td>
                        <td class="px-6 py-4 text-right">{{ number_format($car->price_per_day, 0, '', ' ') }} ₽</td>
                        <td class="px-6 py-4 text-center">
                            <button type="button" wire:click="toggle({{ $car->id }})" class="inline-block border px-3 py-1 text-[11px] uppercase tracking-widest {{ $car->is_available ? 'border-accent/40 bg-accent/10 text-accent' : 'border-line text-muted/60' }}">{{ $car->is_available ? 'Да' : 'Нет' }}</button>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button type="button" wire:click="edit({{ $car->id }})" class="mr-4 text-[11px] uppercase tracking-widest text-muted transition hover:text-accent">Изменить</button>
                            <button type="button" wire:click="delete({{ $car->id }})" wire:confirm="Удалить автомобиль?" class="text-[11px] uppercase tracking-widest text-muted transition hover:text-red-400">Удалить</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-8">{{ $cars->links() }}</div>
</section>
