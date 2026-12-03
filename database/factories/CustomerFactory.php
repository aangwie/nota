<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'pln_number' => fake()->unique()->numerify('###############'),
            'meter_number' => fake()->unique()->numerify('############'),
            'pln_name' => fake()->name(),
            'internet_number' => fake()->unique()->numerify('##########'),
            'internet_name' => fake()->name(),
        ];
    }

    /**
     * Pelanggan yang hanya memiliki data PLN.
     */
    public function plnOnly(): static
    {
        return $this->state(fn (array $attributes) => [
            'internet_number' => null,
            'internet_name' => null,
        ]);
    }

    /**
     * Pelanggan yang hanya memiliki data internet.
     */
    public function internetOnly(): static
    {
        return $this->state(fn (array $attributes) => [
            'pln_number' => null,
            'meter_number' => null,
            'pln_name' => null,
        ]);
    }
}
