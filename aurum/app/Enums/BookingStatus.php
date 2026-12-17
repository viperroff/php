<?php

namespace App\Enums;

enum BookingStatus: string
{
    case AwaitingPayment = 'awaiting_payment';
    case Confirmed = 'confirmed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::AwaitingPayment => 'Ожидает оплаты',
            self::Confirmed => 'Подтверждено',
            self::Cancelled => 'Отменено',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::AwaitingPayment => 'text-accent',
            self::Confirmed => 'text-emerald-400',
            self::Cancelled => 'text-muted',
        };
    }
}
