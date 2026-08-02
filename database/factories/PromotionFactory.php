<?php

namespace Database\Factories;

use App\Models\Promotion;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Promotion> */
class PromotionFactory extends Factory
{
    protected $model = Promotion::class;

    public function definition(): array
    {
        return [
            'libelle' => $this->faker->words(2, true),
            'reduction_percent' => $this->faker->numberBetween(5, 50),
            'date_start' => now()->subDay(),
            'date_end' => now()->addWeek(),
            'is_active' => true,
        ];
    }

    public function expired(): static
    {
        return $this->state(fn () => [
            'date_start' => now()->subMonth(),
            'date_end' => now()->subDay(),
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
