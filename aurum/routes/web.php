<?php

use App\Http\Controllers\ProfileController;
use App\Livewire\Admin\Cars as AdminCars;
use App\Livewire\Admin\Stats as AdminStats;
use App\Livewire\Catalog;
use App\Livewire\CarShow;
use App\Livewire\MyBookings;
use App\Livewire\PaymentCheckout;
use App\Models\Car;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'featured' => Car::with('brand')->where('is_available', true)->orderByDesc('price_per_day')->limit(3)->get(),
    ]);
})->name('home');

Route::get('/catalog', Catalog::class)->name('catalog');
Route::get('/cars/{car}', CarShow::class)->name('cars.show');

Route::middleware('auth')->group(function () {
    Route::get('/bookings', MyBookings::class)->name('bookings');
    Route::get('/bookings/{booking}/checkout', PaymentCheckout::class)->name('checkout');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/', AdminStats::class)->name('admin.stats');
    Route::get('/cars', AdminCars::class)->name('admin.cars');
});

require __DIR__ . '/auth.php';
