<?php

namespace App\Livewire;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Services\Payment\FakePaymentGateway;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class PaymentCheckout extends Component
{
    #[Locked]
    public Booking $booking;

    public function mount(Booking $booking)
    {
        Gate::authorize('view', $booking);

        $this->booking = $booking;
    }

    public function getDaysProperty(): int
    {
        return (int) $this->booking->start_date->diffInDays($this->booking->end_date) + 1;
    }

    public function pay()
    {
        Gate::authorize('pay', $this->booking);

        $payment = $this->booking->payments()->latest()->first();

        if (!$payment) {
            return;
        }

        app(FakePaymentGateway::class)->process($payment);

        $payment->refresh();

        if ($payment->status === \App\Enums\PaymentStatus::Success) {
            $this->booking->forceFill(['status' => BookingStatus::Confirmed])->save();
        }

        $this->dispatch('payment-processed');
    }

    public function cancel()
    {
        Gate::authorize('cancel', $this->booking);

        $this->booking->forceFill(['status' => BookingStatus::Cancelled])->save();

        return $this->redirect(route('bookings'), navigate: true);
    }

    public function render()
    {
        return view('livewire.payment-checkout');
    }
}
