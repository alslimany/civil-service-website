<?php

namespace Database\Factories;

use App\Models\MobileApp;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MobileApp>
 */
class MobileAppFactory extends Factory
{
    protected $model = MobileApp::class;

    public function definition(): array
    {
        $name = fake()->words(2, true);

        return [
            'name' => [
                'ar' => $name,
                'en' => $name,
            ],
            'title' => [
                'ar' => fake()->sentence(3),
                'en' => fake()->sentence(3),
            ],
            'website_url' => fake()->optional()->url(),
            'app_store_url' => fake()->optional()->url(),
            'play_store_url' => fake()->optional()->url(),
            'sort_order' => fake()->numberBetween(0, 20),
            'is_active' => true,
        ];
    }

    public function withWebsiteLink(): static
    {
        return $this->state(fn () => [
            'website_url' => fake()->url(),
            'app_store_url' => null,
            'play_store_url' => null,
        ]);
    }
}
