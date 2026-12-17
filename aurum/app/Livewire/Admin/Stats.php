<?php

namespace App\Livewire\Admin;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Car;
use App\Models\Payment;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Stats extends Component
{
    public function render()
    {
        $revenue = Payment::where('status', PaymentStatus::Success)->sum('amount');
        $bookingsCount = Booking::count();
        $activeBookings = Booking::where('status', BookingStatus::Confirmed)->count();
        $carsCount = Car::count();

        $successCount = Payment::where('status', PaymentStatus::Success)->count();
        $failedCount = Payment::where('status', PaymentStatus::Failed)->count();
        $failedRate = ($successCount + $failedCount) > 0
            ? (int) round($failedCount / ($successCount + $failedCount) * 100)
            : 0;

        $recent = Booking::with(['user', 'car.brand'])
            ->latest()
            ->limit(8)
            ->get();

        return view('livewire.admin.stats', [
            'revenue' => $revenue,
            'bookingsCount' => $bookingsCount,
            'activeBookings' => $activeBookings,
            'carsCount' => $carsCount,
            'failedRate' => $failedRate,
            'recent' => $recent,
        ]);
    }
}
