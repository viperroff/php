<?php

namespace App\Livewire\Admin;

use App\Models\Brand;
use App\Models\Car;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Cars extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showForm = false;

    public ?int $editingId = null;

    public string $brandId = '';

    public string $model = '';

    public string $bodyType = '';

    public string $year = '';

    public string $powerHp = '';

    public string $pricePerDay = '';

    public bool $isAvailable = true;

    protected function rules(): array
    {
        return [
            'brandId' => ['required', 'exists:brands,id'],
            'model' => ['required', 'string', 'max:100'],
            'bodyType' => ['required', 'string', 'max:50'],
            'year' => ['required', 'integer', 'min:1990', 'max:' . (date('Y') + 1)],
            'powerHp' => ['required', 'integer', 'min:50', 'max:2000'],
            'pricePerDay' => ['required', 'integer', 'min:1000', 'max:10000000'],
            'isAvailable' => ['boolean'],
        ];
    }

    protected function messages(): array
    {
        return [
            'brandId.required' => 'Выберите бренд',
            'model.required' => 'Укажите модель',
            'bodyType.required' => 'Укажите тип кузова',
            'year.required' => 'Укажите год выпуска',
            'powerHp.required' => 'Укажите мощность',
            'pricePerDay.required' => 'Укажите тариф в сутки',
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id)
    {
        $car = Car::findOrFail($id);

        $this->editingId = $car->id;
        $this->brandId = (string) $car->brand_id;
        $this->model = $car->model;
        $this->bodyType = $car->body_type;
        $this->year = (string) $car->year;
        $this->powerHp = (string) $car->power_hp;
        $this->pricePerDay = (string) $car->price_per_day;
        $this->isAvailable = $car->is_available;
        $this->showForm = true;
    }

    public function save()
    {
        $validated = $this->validate();

        $data = [
            'brand_id' => (int) $validated['brandId'],
            'model' => $validated['model'],
            'body_type' => $validated['bodyType'],
            'year' => (int) $validated['year'],
            'power_hp' => (int) $validated['powerHp'],
            'price_per_day' => (int) $validated['pricePerDay'],
            'is_available' => $validated['isAvailable'],
        ];

        Car::updateOrCreate(['id' => $this->editingId], $data);

        $this->resetForm();
        $this->showForm = false;
    }

    public function toggle(int $id)
    {
        $car = Car::findOrFail($id);
        $car->update(['is_available' => !$car->is_available]);
    }

    public function delete(int $id)
    {
        Car::findOrFail($id)->delete();
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->brandId = '';
        $this->model = '';
        $this->bodyType = '';
        $this->year = '';
        $this->powerHp = '';
        $this->pricePerDay = '';
        $this->isAvailable = true;
        $this->resetValidation();
    }

    public function render()
    {
        $cars = Car::query()
            ->with('brand')
            ->when($this->search, function ($query) {
                $query->where('model', 'like', "%{$this->search}%")
                    ->orWhereHas('brand', fn ($q) => $q->where('name', 'like', "%{$this->search}%"));
            })
            ->orderBy('model')
            ->paginate(12);

        return view('livewire.admin.cars', [
            'cars' => $cars,
            'brands' => Brand::orderBy('name')->get(),
        ]);
    }
}
