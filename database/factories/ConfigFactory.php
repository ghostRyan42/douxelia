<?php

namespace Database\Factories;

use App\Models\Config;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Config> */
class ConfigFactory extends Factory
{
    protected $model = Config::class;

    public function definition(): array
    {
        return [
            'label' => $this->faker->unique()->slug(2),
            'numero' => '1',
            'description' => $this->faker->sentence(),
        ];
    }
}
