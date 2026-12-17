<?php

namespace App\Livewire;

use App\Models\Brand;
use App\Models\Car;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Catalog extends Component
{
    use WithPagination;

    #[Url]
    public $brand = '';

    #[Url]
    public $bodyType = '';

    #[Url]
    public $sort = 'price_asc';

    public function updating()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Car::query()
            ->with('brand')
            ->orderBy('price_per_day');

        $query->when($this->brand, fn ($q) => $q->where('brand_id', $this->brand));
        $query->when($this->bodyType, fn ($q) => $q->where('body_type', $this->bodyType));

        match ($this->sort) {
            'price_desc' => $query->orderByDesc('price_per_day'),
            'power_desc' => $query->orderByDesc('power_hp'),
            'year_desc' => $query->orderByDesc('year'),
            default => $query->orderBy('price_per_day'),
        };

        return view('livewire.catalog', [
            'cars' => $query->paginate(9),
            'brands' => Brand::orderBy('name')->get(),
            'bodyTypes' => Car::query()->select('body_type')->distinct()->orderBy('body_type')->pluck('body_type'),
        ]);
    }
}
