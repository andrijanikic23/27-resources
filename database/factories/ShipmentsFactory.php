<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Shipment>
 */
class ShipmentsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'from_city' => $this->faker->city(),
            'from_country' => $this->faker->country(),
            'to_city' => $this->faker->city(),
            'to_country' => $this->faker->country(),
            'price' => $this->faker->numberBetween(10, 10000),
            'status' => $this->faker->randomElement(['pending', 'active', 'done']),
            'user_id' => User::factory(),   // automatski kreira korisnika ako ne postoji
            'details' => $this->faker->paragraph(),
        ];
    }
}
