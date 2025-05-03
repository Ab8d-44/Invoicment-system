<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
class InvoiceFactory extends Factory
{
    public function definition()
    {
        return [
            'customer_id' => \App\Models\Customer::factory(),
            'driver_id' => \App\Models\Driver::factory(),
            'status' => $this->faker->randomElement(['pending', 'paid', 'canceled']),
            'billed_date' => $this->faker->dateTimeBetween('-1 month', '+1 month'),
            'paid_date' => $this->faker->dateTimeBetween('-1 month', '+1 month'),
        ];
    }
}

