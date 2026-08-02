<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductDetails;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ProductDetails> */
class ProductDetailsFactory extends Factory
{
    protected $model = ProductDetails::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'about' => $this->faker->paragraph(),
            'sizes' => ['S', 'M', 'L'],
            'colors' => ['Noir', 'Rouge'],
        ];
    }
}
