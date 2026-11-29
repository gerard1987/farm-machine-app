<?php

namespace Database\Factories;

use App\Enums\PaymentStatus;
use App\Models\Stock;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'stock_id' => Stock::factory(),
            'session_id' => Str::random(40),
            'payment_status' => PaymentStatus::Open,
        ];
    }

    /**
     * Indicate that the payment has been received.
     */
    public function received(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_status' => PaymentStatus::Received,
        ]);
    }
}
