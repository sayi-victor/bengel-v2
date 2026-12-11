<?php

namespace Database\Factories;

use App\Models\Currency;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $cedes = Currency::where("code", "GHS")->first();

        if (!$cedes) return [];

        return [
            "pid" => (string) fake()->unique()->numberBetween(100000, 999999),
            "amount_minor" => fake()->numberBetween(100, 50000),
            "method" => fake()->randomElement(["bank", "card", "mobile", "cash"]),
            "description" => fake()->optional(0.7)->sentence(),
            "currency_id" => $cedes->id,
            "paid_at" => fake()->dateTimeBetween('-90 days', 'now'),
        ];
    }
}
