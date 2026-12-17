<section class="container-x py-16">
    <div class="mx-auto max-w-3xl">
        <div class="label-caps">Оплата</div>
        <h1 class="mt-3 font-display text-5xl font-light">Оформление брони</h1>

        <div class="mt-10 border border-line bg-surface p-8">
            <div class="label-caps">{{ $booking->car->brand->name }}</div>
            <div class="mt-2 font-display text-3xl font-light">{{ $booking->car->model }}</div>
            <div class="mt-6 grid gap-px border border-line bg-line sm:grid-cols-3">
                <div class="bg-surface px-6 py-5">
                    <div class="label-caps">Даты</div>
                    <div class="mt-2">{{ $booking->start_date->format('d.m.Y') }} — {{ $booking->end_date->format('d.m.Y') }}</div>
                </div>
                <div class="bg-surface px-6 py-5">
                    <div class="label-caps">Срок</div>
                    <div class="mt-2">{{ trans_choice('сутка|сутки|суток', $days) }}</div>
                </div>
                <div class="bg-surface px-6 py-5">
                    <div class="label-caps">Сумма</div>
                    <div class="mt-2 font-display text-2xl text-accent">{{ number_format($booking->total_price, 0, '', ' ') }} ₽</div>
                </div>
            </div>

            @php $payment = $booking->latestPayment; @endphp

            @if ($booking->status->value === 'confirmed')
                <div class="mt-8 border border-emerald-900/40 bg-emerald-950/20 px-6 py-5">
                    <div class="font-display text-xl text-emerald-400">Бронь подтверждена</div>
                    <p class="mt-2 text-sm text-muted">Референс транзакции: {{ $payment->reference }}</p>
                </div>
                <a href="{{ route('bookings') }}" class="mt-6 inline-block label-caps transition hover:text-accent">Мои бронирования →</a>
            @elseif ($booking->status->value === 'cancelled')
                <div class="mt-8 border border-line px-6 py-5">
                    <div class="font-display text-xl text-muted">Бронь отменена</div>
                </div>
            @else
                @if ($payment && $payment->status->value === 'failed')
                    <div class="mt-8 border border-red-900/40 bg-red-950/20 px-6 py-5">
                        <div class="font-display text-xl text-red-400">Платёж отклонён</div>
                        <p class="mt-2 text-sm text-muted">Причина: {{ $payment->reason }}</p>
                        <p class="mt-1 text-sm text-muted">Попыток: {{ $payment->attempts }}</p>
                    </div>
                @elseif ($payment && $payment->status->value === 'pending')
                    <div class="mt-8 border border-line px-6 py-5 text-sm text-muted">Обработка платежа…</div>
                @endif

                <div class="mt-8 flex flex-wrap gap-4">
                    <button wire:click="pay" wire:loading.attr="disabled" class="border border-accent bg-accent px-10 py-4 text-[12px] uppercase tracking-[0.25em] text-ink transition hover:bg-[#D5B36E] disabled:cursor-not-allowed disabled:opacity-50">
                        @if ($payment && $payment->status->value === 'failed')
                            Повторить оплату
                        @else
                            Оплатить {{ number_format($booking->total_price, 0, '', ' ') }} ₽
                        @endif
                    </button>
                    <button wire:click="cancel" wire:confirm="Отменить бронь?" class="border border-line px-10 py-4 text-[12px] uppercase tracking-[0.25em] text-muted transition hover:border-red-900/50 hover:text-red-400">Отменить бронь</button>
                </div>
            @endif
        </div>

        <a href="{{ route('bookings') }}" class="mt-8 inline-block label-caps text-muted transition hover:text-accent">← Мои бронирования</a>
    </div>
</section>
