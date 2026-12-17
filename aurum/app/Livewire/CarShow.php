<?php

namespace App\Livewire;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Car;
use App\Models\Payment;
use App\Services\Payment\FakePaymentGateway;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class CarShow extends Component
{
    #[Locked]
    public Car $car;

    public string $startDate = '';

    public string $endDate = '';

    public function mount(Car $car)
    {
        $this->car = $car;
    }

    protected function rules(): array
    {
        return [
            'startDate' => ['required', 'date', 'after_or_equal:today'],
            'endDate' => ['required', 'date', 'after:startDate'],
        ];
    }

    protected function messages(): array
    {
        return [
            'startDate.required' => 'Укажите дату начала аренды',
            'startDate.after_or_equal' => 'Дата начала не может быть в прошлом',
            'endDate.required' => 'Укажите дату окончания аренды',
            'endDate.after' => 'Дата окончания должна быть позже даты начала',
        ];
    }

    public function getDaysProperty(): ?int
    {
        if (!$this->startDate || !$this->endDate) {
            return null;
        }

        $start = \Illuminate\Support\Carbon::parse($this->startDate);
        $end = \Illuminate\Support\Carbon::parse($this->endDate);

        return $start->greaterThan($end) ? null : (int) $start->diffInDays($end) + 1;
    }

    public function getTotalProperty(): ?int
    {
        return $this->days ? $this->days * $this->car->price_per_day : null;
    }

    public function getIsOccupiedProperty(): bool
    {
        if (!$this->startDate || !$this->endDate || !$this->days) {
            return false;
        }

        return Booking::where('car_id', $this->car->id)
            ->whereIn('status', [BookingStatus::AwaitingPayment, BookingStatus::Confirmed])
            ->where('start_date', '<=', $this->endDate)
            ->where('end_date', '>=', $this->startDate)
            ->exists();
    }

    public function book()
    {
        if (!$this->car->is_available) {
            return;
        }

        $validated = $this->validate();

        if ($this->isOccupied) {
            $this->addError('startDate', 'Автомобиль занят на выбранные даты');

            return;
        }

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'car_id' => $this->car->id,
            'start_date' => $validated['startDate'],
            'end_date' => $validated['endDate'],
            'total_price' => $this->total,
            'status' => BookingStatus::AwaitingPayment,
        ]);

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => $booking->total_price,
            'status' => PaymentStatus::Pending,
            'attempts' => 0,
        ]);

        app(FakePaymentGateway::class)->process($payment);

        return $this->redirect(route('checkout', $booking), navigate: true);
    }

    public function render()
    {
        return view('livewire.car-show');
    }
}
