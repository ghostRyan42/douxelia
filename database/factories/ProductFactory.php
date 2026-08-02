<?php

namespace Database\Factories;

use App\Enums\Product_status;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->words(3, true);

        return [
            'category_id' => Category::factory(),
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'description' => $this->faker->paragraph(),
            'image' => 'products/'.Str::slug($name).'.jpg',
            'price' => $this->faker->numberBetween(5_000, 80_000),
            'stock' => $this->faker->numberBetween(1, 40),
            'code' => strtoupper(Str::random(8)),
            'status' => 'active',
            'product_status' => Product_status::NEW_ARRIVAL->value,
            'promo_id' => null,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['status' => 'inactive']);
    }

    public function outOfStock(): static
    {
        return $this->state(fn () => ['stock' => 0]);
    }

    public function status(Product_status $status): static
    {
        return $this->state(fn () => ['product_status' => $status->value]);
    }
}
