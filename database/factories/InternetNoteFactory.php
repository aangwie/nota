<?php

namespace Database\Factories;

use App\Models\InternetNote;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InternetNote>
 */
class InternetNoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'service_type' => fake()->randomElement(InternetNote::SERVICE_TYPES),
            'internet_number' => fake()->unique()->numerify('##########'),
            'internet_name' => fake()->name(),
            'customer_name' => fake()->name(),
            'payment_date' => fake()->date(),
            'package_name' => fake()->randomElement(['Paket 10 Mbps', 'Paket 20 Mbps', 'Paket 50 Mbps']),
            'package_price' => fake()->numberBetween(100000, 500000),
            'admin_fee' => 2500,
        ];
    }
}
