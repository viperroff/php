<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Car;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Role::findOrCreate('admin');
        Role::findOrCreate('client');

        User::updateOrCreate(
            ['email' => 'admin@aurum.ru'],
            ['name' => 'Администратор', 'password' => 'password']
        )->assignRole('admin');

        User::updateOrCreate(
            ['email' => 'client@aurum.ru'],
            ['name' => 'Александр Волков', 'password' => 'password']
        )->assignRole('client');

        $fleet = [
            'Rolls-Royce' => [
                ['Ghost', 'Седан', 2023, 571, 120000],
                ['Cullinan', 'SUV', 2022, 563, 145000],
            ],
            'Bentley' => [
                ['Continental GT', 'Купе', 2023, 659, 110000],
                ['Flying Spur', 'Седан', 2022, 550, 98000],
            ],
            'Mercedes-Benz' => [
                ['S 500 4MATIC', 'Седан', 2023, 435, 42000],
                ['EQS 580', 'Седан', 2023, 523, 39000],
                ['G 63 AMG', 'SUV', 2024, 585, 65000],
            ],
            'BMW' => [
                ['750i xDrive', 'Седан', 2023, 530, 38000],
                ['M8 Competition', 'Купе', 2022, 625, 54000],
            ],
            'Porsche' => [
                ['911 Carrera 4S', 'Купе', 2023, 450, 58000],
                ['Panamera Turbo', 'Лифтбек', 2023, 630, 52000],
            ],
            'Land Rover' => [
                ['Range Rover Autobiography', 'SUV', 2023, 523, 48000],
                ['Defender 110 V8', 'SUV', 2023, 525, 36000],
            ],
            'Ferrari' => [
                ['Roma', 'Купе', 2022, 620, 92000],
                ['Portofino M', 'Кабриолет', 2022, 620, 88000],
            ],
            'Lamborghini' => [
                ['Huracán EVO', 'Купе', 2023, 640, 115000],
                ['Urus Performante', 'SUV', 2023, 666, 95000],
            ],
            'Aston Martin' => [
                ['DB11 V8', 'Купе', 2022, 510, 78000],
                ['DBX707', 'SUV', 2023, 707, 82000],
            ],
            'Genesis' => [
                ['G90', 'Седан', 2023, 380, 24000],
            ],
            'Audi' => [
                ['A8 L 60 TFSI', 'Седан', 2023, 460, 30000],
                ['RS 6 Avant', 'Универсал', 2023, 630, 46000],
            ],
            'Jaguar' => [
                ['F-Type R', 'Купе', 2022, 575, 44000],
            ],
        ];

        foreach ($fleet as $brandName => $models) {
            $brand = Brand::create(['name' => $brandName]);

            foreach ($models as [$model, $bodyType, $year, $power, $price]) {
                Car::create([
                    'brand_id' => $brand->id,
                    'model' => $model,
                    'body_type' => $bodyType,
                    'year' => $year,
                    'power_hp' => $power,
                    'price_per_day' => $price,
                    'is_available' => true,
                ]);
            }
        }
    }
}
