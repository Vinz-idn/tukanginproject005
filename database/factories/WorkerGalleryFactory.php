<?php

namespace Database\Factories;

use App\Models\WorkerGallery;
use App\Models\WorkerProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkerGallery>
 */
class WorkerGalleryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'worker_profile_id' => WorkerProfile::factory(),
            'image_path' => 'worker-galleries/sample-'.fake()->uuid().'.jpg',
            'title' => fake()->sentence(3),
            'description' => fake()->sentence(),
        ];
    }
}
