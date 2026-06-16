<?php

namespace Database\Factories;

use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ServiceCategory>
 */
class ServiceCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Service AC',
            'Perbaikan Listrik',
            'Renovasi Rumah',
            'Taman dan Kebun',
            'Jasa Kebersihan',
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(10, 99),
            'description' => fake()->sentence(10),
            'icon' => fake()->randomElement(['wrench-screwdriver', 'bolt', 'home-modern', 'sparkles']),
            'is_active' => true,
        ];
    }
}
