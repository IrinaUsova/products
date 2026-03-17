<?php

namespace Database\Factories;

use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'amount' => $this->faker->randomFloat(1, 0, 500),
            'from_user_id' => User::get()->random()->id,
            'to_user_id' => $this->faker->boolean(10) ? User::get()->random()->id : null,
            'type_id' => 1,
            'status_id' => Status::get()->random()->id,
            'after' => $this->faker->boolean(90) ?
                $this->faker->dateTimeBetween('now', '+2days') : null
        ];
    }
}
