<section class="container-x py-16">
    <div class="label-caps">Личный кабинет</div>
    <h1 class="mt-3 font-display text-5xl font-light">Мои бронирования</h1>

    <div class="mt-10 space-y-px border border-line bg-line">
        @forelse ($bookings as $booking)
            <div class="bg-surface p-6" wire:key="booking-{{ $booking->id }}">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="label-caps">{{ $booking->car->brand->name }}</div>
                        <div class="mt-1 font-display text-xl">{{ $booking->car->model }}</div>
                        <div class="mt-1 text-sm text-muted">
                            {{ $booking->start_date->format('d.m.Y') }} — {{ $booking->end_date->format('d.m.Y') }}
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-6">
                        <span class="font-display text-2xl">{{ number_format($booking->total_price, 0, '', ' ') }} ₽</span>
                        <span class="label-caps {{ $booking->status->color() }}">{{ $booking->status->label() }}</span>
                        @if ($booking->status->value === 'awaiting_payment')
                            <a href="{{ route('checkout', $booking) }}" class="border border-accent bg-accent px-5 py-2 text-[11px] uppercase tracking-[0.2em] text-ink transition hover:bg-[#D5B36E]">Оплатить</a>
                            <button wire:click="cancel({{ $booking->id }})" wire:confirm="Отменить бронь?" class="label-caps text-muted transition hover:text-red-400">Отменить</button>
                        @elseif ($booking->status->value === 'confirmed')
                            <a href="{{ route('checkout', $booking) }}" class="label-caps text-muted transition hover:text-accent">Детали →</a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-surface p-12 text-center text-muted">Пока нет бронирований. <a href="{{ route('catalog') }}" class="text-accent">Выбрать автомобиль</a>.</div>
        @endforelse
    </div>

    <div class="mt-10">{{ $bookings->links() }}</div>
</section>
