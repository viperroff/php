@extends('layouts.app')

@section('title', 'AURUM — бронирование премиальных автомобилей')

@section('content')
    <section class="container-x py-24 sm:py-36">
        <div class="max-w-3xl">
            <div class="label-caps">Клуб аренды премиальных автомобилей</div>
            <h1 class="mt-6 font-display text-5xl font-light leading-tight sm:text-7xl">
                Исключительные автомобили<br>
                <span class="text-accent">для исключительных</span> событий
            </h1>
            <p class="mt-8 max-w-xl text-lg leading-relaxed text-muted">
                Бронирование за несколько минут, подача в течение часа и полный контроль над каждым этапом поездки. Флот из {{ $featured->count() > 0 ? 'более двухсот' : '' }} представительских, спортивных и внедорожных автомобилей ведущих марок.
            </p>
            <div class="mt-12 flex flex-wrap items-center gap-6">
                <a href="{{ route('catalog') }}" class="border border-accent bg-accent px-10 py-4 text-[12px] uppercase tracking-[0.25em] text-ink transition hover:bg-[#D5B36E]">Выбрать автомобиль</a>
                <a href="{{ route('register') }}" class="label-caps transition hover:text-accent">Стать членом клуба</a>
            </div>
        </div>
    </section>

    <section class="border-t border-line py-20">
        <div class="container-x">
            <div class="flex items-end justify-between gap-6">
                <div>
                    <div class="label-caps">Флот</div>
                    <h2 class="mt-3 font-display text-4xl font-light">Избранное</h2>
                </div>
                <a href="{{ route('catalog') }}" class="label-caps transition hover:text-accent">Весь флот →</a>
            </div>
            <div class="mt-10 grid gap-px border border-line bg-line md:grid-cols-3">
                @forelse ($featured as $car)
                    <a href="{{ route('cars.show', $car) }}" class="group bg-surface p-8 transition hover:bg-[#18181C]" wire:key="featured-{{ $car->id }}">
                        <div class="label-caps">{{ $car->brand->name }}</div>
                        <div class="mt-3 font-display text-2xl font-light">{{ $car->model }}</div>
                        <div class="mt-2 text-sm text-muted">{{ $car->body_type }} · {{ $car->year }} · {{ $car->power_hp }} л.с.</div>
                        <div class="mt-8 flex items-baseline justify-between">
                            <span class="text-muted">от</span>
                            <span class="font-display text-2xl text-accent">{{ number_format($car->price_per_day, 0, '', ' ') }} ₽ <span class="text-sm text-muted">/ сутки</span></span>
                        </div>
                    </a>
                @empty
                    <div class="bg-surface p-8 text-muted">Флот пока не наполнен.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="border-t border-line py-20">
        <div class="container-x grid gap-px border border-line bg-line sm:grid-cols-3">
            <div class="bg-surface p-8">
                <div class="font-display text-5xl font-light text-accent">01</div>
                <h3 class="mt-4 font-display text-xl">Бронирование онлайн</h3>
                <p class="mt-3 text-sm leading-relaxed text-muted">Выбирайте даты в каталоге — система сама проверит занятость автомобиля и рассчитает стоимость аренды.</p>
            </div>
            <div class="bg-surface p-8">
                <div class="font-display text-5xl font-light text-accent">02</div>
                <h3 class="mt-4 font-display text-xl">Подтверждение платежа</h3>
                <p class="mt-3 text-sm leading-relaxed text-muted">Оплата проходит через платёжный шлюз, каждая операция получает уникальный референс транзакции.</p>
            </div>
            <div class="bg-surface p-8">
                <div class="font-display text-5xl font-light text-accent">03</div>
                <h3 class="mt-4 font-display text-xl">Передача автомобиля</h3>
                <p class="mt-3 text-sm leading-relaxed text-muted">Личный менеджер организует подачу по адресу и сопровождает поездку на всём её протяжении.</p>
            </div>
        </div>
    </section>
@endsection
