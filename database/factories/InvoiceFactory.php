<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = $this->faker->randomElement(['paid', 'unpaid', 'overdue']);
        return [
            'customer_id'=>Customer::factory(),
            'amount' => $this->faker->randomFloat(2, 10, 1000),
            'status' => $status,
            'billdate' => $this->faker->dateTimeBetween('-1 year', 'now')->getTimestamp(),
            'paydate' => $this->faker->dateTimeBetween('-1 year', 'now')->getTimestamp(),
        ];
    }
}
