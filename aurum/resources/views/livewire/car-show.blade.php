<section class="container-x py-16">
    <a href="{{ route('catalog') }}" class="label-caps text-muted transition hover:text-accent">← Назад к флоту</a>

    <div class="mt-8 grid gap-12 lg:grid-cols-[1fr_420px]">
        <div>
            <div class="label-caps">{{ $car->brand->name }}</div>
            <h1 class="mt-3 font-display text-6xl font-light">{{ $car->model }}</h1>
            <div class="mt-8 grid gap-px border border-line bg-line sm:grid-cols-4">
                <div class="bg-surface px-6 py-6">
                    <div class="label-caps">Год</div>
                    <div class="mt-2 font-display text-2xl">{{ $car->year }}</div>
                </div>
                <div class="bg-surface px-6 py-6">
                    <div class="label-caps">Кузов</div>
                    <div class="mt-2 font-display text-2xl">{{ $car->body_type }}</div>
                </div>
                <div class="bg-surface px-6 py-6">
                    <div class="label-caps">Мощность</div>
                    <div class="mt-2 font-display text-2xl">{{ $car->power_hp }} л.с.</div>
                </div>
                <div class="bg-surface px-6 py-6">
                    <div class="label-caps">Тариф</div>
                    <div class="mt-2 font-display text-2xl text-accent">{{ number_format($car->price_per_day, 0, '', ' ') }} ₽</div>
                </div>
            </div>
        </div>

        <aside class="h-fit border border-line bg-surface p-8">
            <div class="label-caps">Бронирование</div>
            <h2 class="mt-3 font-display text-2xl font-light">Выберите даты</h2>

            @if ($car->is_available)
                <form wire:submit="book" class="mt-8 space-y-5">
                    <div>
                        <label class="label-caps">Начало аренды</label>
                        <input type="date" wire:model.live="startDate" min="{{ now()->toDateString() }}" class="input-dark mt-2">
                        @error('startDate') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label-caps">Окончание аренды</label>
                        <input type="date" wire:model.live="endDate" min="{{ now()->toDateString() }}" class="input-dark mt-2">
                        @error('endDate') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
                    </div>

                    @if ($days)
                        <div class="border-y border-line py-5">
                            <div class="flex justify-between text-sm">
                                <span class="text-muted">{{ trans_choice('сутка|сутки|суток', $days) }}</span>
                                <span>{{ $days }} × {{ number_format($car->price_per_day, 0, '', ' ') }} ₽</span>
                            </div>
                            <div class="mt-3 flex items-baseline justify-between">
                                <span class="label-caps">Итого</span>
                                <span class="font-display text-3xl text-accent">{{ number_format($total, 0, '', ' ') }} ₽</span>
                            </div>
                        </div>
                    @endif

                    @if ($isOccupied)
                        <div class="border border-yellow-900/40 bg-yellow-950/20 px-4 py-3 text-sm text-yellow-500">
                            Автомобиль занят на выбранные даты.
                        </div>
                    @endif

                    <x-primary-button wire:loading.attr="disabled">Забронировать</x-primary-button>
                </form>
            @else
                <p class="mt-8 text-sm text-muted">Автомобиль находится в прокате. Загляните позже или выберите другой из каталога.</p>
            @endif
        </aside>
    </div>
</section>
