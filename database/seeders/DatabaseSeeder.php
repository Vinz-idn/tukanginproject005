<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use App\Models\User;
use App\Models\WorkerProfile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categoryNames = [
            ['name' => 'Service AC', 'icon' => 'snowflake', 'description' => 'Perawatan, pembersihan, dan perbaikan pendingin ruangan.'],
            ['name' => 'Perbaikan Listrik', 'icon' => 'bolt', 'description' => 'Pengecekan instalasi, MCB, lampu, dan gangguan arus.'],
            ['name' => 'Renovasi Rumah', 'icon' => 'home-modern', 'description' => 'Perbaikan bangunan, cat, plafon, dan sentuhan renovasi kecil.'],
            ['name' => 'Taman dan Kebun', 'icon' => 'sparkles', 'description' => 'Perawatan halaman, potong rumput, dan penataan kebun.'],
        ];

        $categories = collect($categoryNames)->map(function (array $category) {
            return ServiceCategory::query()->firstOrCreate(
                ['name' => $category['name']],
                [
                    'slug' => Str::slug($category['name']),
                    'icon' => $category['icon'],
                    'description' => $category['description'],
                    'is_active' => true,
                ],
            );
        });

        User::query()->firstOrCreate(
            ['email' => 'admin@tukangin.test'],
            [
                'name' => 'Admin Tukangin',
                'user_type' => User::TYPE_ADMIN,
                'password' => bcrypt('password'),
            ],
        );

        User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test Customer',
                'user_type' => User::TYPE_CUSTOMER,
                'password' => bcrypt('password'),
            ],
        );

        if (WorkerProfile::query()->count() === 0) {
            WorkerProfile::factory()
                ->count(6)
                ->state(fn () => [
                    'service_category_id' => $categories->random()->id,
                ])
                ->create();
        }
    }
}
