<div class="space-y-10">
    <div class="grid gap-px border border-line bg-line sm:grid-cols-2 lg:grid-cols-5">
        <div class="bg-surface px-6 py-6"><div class="label-caps">Выручка</div><div class="mt-2 font-display text-2xl text-accent">{{ number_format($revenue, 0, '', ' ') }} ₽</div></div>
        <div class="bg-surface px-6 py-6"><div class="label-caps">Бронирований</div><div class="mt-2 font-display text-2xl">{{ $bookingsCount }}</div></div>
        <div class="bg-surface px-6 py-6"><div class="label-caps">Активных</div><div class="mt-2 font-display text-2xl">{{ $activeBookings }}</div></div>
        <div class="bg-surface px-6 py-6"><div class="label-caps">Автомобилей</div><div class="mt-2 font-display text-2xl">{{ $carsCount }}</div></div>
        <div class="bg-surface px-6 py-6"><div class="label-caps">Отказы платежей</div><div class="mt-2 font-display text-2xl">{{ $failedRate }}%</div></div>
    </div>
    <div>
        <h2 class="font-display text-2xl">Последние бронирования</h2>
        <div class="mt-6 overflow-x-auto border border-line">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-line bg-surface text-left">
                    <th class="label-caps px-6 py-4 font-normal">Клиент</th><th class="label-caps px-6 py-4 font-normal">Автомобиль</th>
                    <th class="label-caps px-6 py-4 font-normal">Даты</th><th class="label-caps px-6 py-4 font-normal text-right">Сумма</th>
                    <th class="label-caps px-6 py-4 font-normal">Статус</th>
                </tr></thead>
                <tbody>
                    @forelse ($recent as $item)
                        <tr class="border-b border-line/60" wire:key="recent-{{ $item->id }}">
                            <td class="px-6 py-4">{{ $item->user->name }}</td>
                            <td class="px-6 py-4">{{ $item->car->brand->name }} {{ $item->car->model }}</td>
                            <td class="px-6 py-4 text-muted">{{ $item->start_date->format('d.m.Y') }} — {{ $item->end_date->format('d.m.Y') }}</td>
                            <td class="px-6 py-4 text-right">{{ number_format($item->total_price, 0, '', ' ') }} ₽</td>
                            <td class="px-6 py-4 text-muted">{{ $item->status->label() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-10 text-center text-muted">Пока нет бронирований</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
