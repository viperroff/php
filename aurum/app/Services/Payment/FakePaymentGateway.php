<?php

namespace App\Services\Payment;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class FakePaymentGateway
{
    private const SUCCESS_RATE = 80;

    public function process(Payment $payment): PaymentStatus
    {
        $payment->forceFill([
            'status' => PaymentStatus::Pending,
            'attempts' => $payment->attempts + 1,
        ])->save();

        if (random_int(1, 100) <= self::SUCCESS_RATE) {
            $payment->forceFill([
                'status' => PaymentStatus::Success,
                'reference' => 'AUR-' . strtoupper(Str::random(10)),
                'reason' => null,
            ])->save();

            return PaymentStatus::Success;
        }

        $payment->forceFill([
            'status' => PaymentStatus::Failed,
            'reason' => Arr::random(self::REASONS),
        ])->save();

        return PaymentStatus::Failed;
    }

    private const REASONS = [
        'Банк-эмитент отклонил операцию',
        'Превышен лимит по карте',
        'Платёжная система временно недоступна',
        'Транзакция отклонена службой безопасности банка',
    ];
}
