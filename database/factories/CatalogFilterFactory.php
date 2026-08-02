<?php

namespace Database\Factories;

use App\Models\CatalogFilter;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CatalogFilter> */
class CatalogFilterFactory extends Factory
{
    protected $model = CatalogFilter::class;

    public function definition(): array
    {
        return [
            'key' => $this->faker->unique()->slug(1),
            'label' => ucfirst($this->faker->word()),
            'source' => CatalogFilter::SOURCE_COLOR,
            'type' => 'options',
            'options' => null,
            'is_active' => true,
            'is_multiple' => true,
            'position' => 1,
        ];
    }

    public function custom(array $options): static
    {
        return $this->state(fn () => [
            'source' => CatalogFilter::SOURCE_CUSTOM,
            'type' => 'options',
            'options' => $options,
        ]);
    }
}
