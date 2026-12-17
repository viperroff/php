<?php

namespace App\Livewire;

use App\Enums\BookingStatus;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class MyBookings extends Component
{
    public function cancel(int $bookingId)
    {
        $booking = Auth::user()->bookings()->findOrFail($bookingId);

        if ($booking->status === BookingStatus::AwaitingPayment) {
            $booking->forceFill(['status' => BookingStatus::Cancelled])->save();
        }
    }

    public function render()
    {
        return view('livewire.my-bookings', [
            'bookings' => Auth::user()->bookings()
                ->with('car.brand')
                ->latest()
                ->paginate(10),
        ]);
    }
}
