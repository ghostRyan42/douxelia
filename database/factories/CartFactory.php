<?php

namespace Database\Factories;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Cart> */
class CartFactory extends Factory
{
    protected $model = Cart::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            // Le stock par défaut couvre la quantité : un panier fabriqué doit
            // être commandable, sinon les tests échouent au hasard du tirage.
            'product_id' => Product::factory()->state(['stock' => 10]),
            'quantity' => $this->faker->numberBetween(1, 3),
            'size' => null,
            'color' => null,
        ];
    }
}
