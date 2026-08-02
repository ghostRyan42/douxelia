<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserDetails;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<UserDetails> */
class UserDetailsFactory extends Factory
{
    protected $model = UserDetails::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'company_name' => $this->faker->company(),
            'phone' => $this->faker->numerify('##########'),
            'address_line1' => $this->faker->streetAddress(),
            'address_line2' => 'Cocody',
            'country' => "Côte d'Ivoire",
            'city' => 'Abidjan',
            'order_notes' => null,
        ];
    }
}
