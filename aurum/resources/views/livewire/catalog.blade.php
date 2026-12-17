<section class="container-x py-16">
    <div class="label-caps">Каталог</div>
    <h1 class="mt-3 font-display text-5xl font-light">Флот AURUM</h1>

    <div class="mt-10 grid gap-4 sm:grid-cols-3">
        <div>
            <label class="label-caps">Бренд</label>
            <select wire:model.live="brand" class="input-dark mt-2">
                <option value="">Все бренды</option>
                @foreach ($brands as $item)
                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label-caps">Тип кузова</label>
            <select wire:model.live="bodyType" class="input-dark mt-2">
                <option value="">Любой</option>
                @foreach ($bodyTypes as $item)
                    <option value="{{ $item }}">{{ $item }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label-caps">Сортировка</label>
            <select wire:model.live="sort" class="input-dark mt-2">
                <option value="price_asc">Тариф: по возрастанию</option>
                <option value="price_desc">Тариф: по убыванию</option>
                <option value="power_desc">Мощность</option>
                <option value="year_desc">Год выпуска</option>
            </select>
        </div>
    </div>

    <div class="mt-12 grid gap-px border border-line bg-line md:grid-cols-2 lg:grid-cols-3">
        @forelse ($cars as $car)
            <a href="{{ route('cars.show', $car) }}" class="group bg-surface p-8 transition hover:bg-[#18181C]" wire:key="car-{{ $car->id }}">
                <div class="flex items-start justify-between gap-4">
                    <div class="label-caps">{{ $car->brand->name }}</div>
                    @unless ($car->is_available)
                        <span class="label-caps text-muted">В прокате</span>
                    @endunless
                </div>
                <div class="mt-3 font-display text-2xl font-light">{{ $car->model }}</div>
                <div class="mt-2 text-sm text-muted">{{ $car->body_type }} · {{ $car->year }} · {{ $car->power_hp }} л.с.</div>
                <div class="mt-8 flex items-baseline justify-between">
                    <span class="text-muted">от</span>
                    <span class="font-display text-2xl text-accent">{{ number_format($car->price_per_day, 0, '', ' ') }} ₽ <span class="text-sm text-muted">/ сутки</span></span>
                </div>
            </a>
        @empty
            <div class="bg-surface p-12 text-center text-muted">Под фильтры ничего не подошло.</div>
        @endforelse
    </div>

    <div class="mt-10">{{ $cars->links() }}</div>
</section>
