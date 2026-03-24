<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Factories\Factory;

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
            'user_id' => User::factory(),
            'wallet_id' => Wallet::factory(),
            'category_id' => Category::factory(),
            'type' => fake()->randomElement(['income', 'expense']), // Kita fokus ke in/out dulu
            'amount' => fake()->numberBetween(10000, 500000),
            'note' => fake()->sentence(3),
            'date' => fake()->dateTimeBetween('-1 month', 'now'),               
        ];
    }
}
