<?php

namespace Database\Factories;

use App\Models\CashFlow;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CashFlowFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = CashFlow::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => Str::random(5),
            'description' => $this->faker->text,
            'is_debit' => $this->faker->randomNumber(),
            'amount' => $this->faker->randomDigit,
            'account_balance' => $this->faker->randomDigit,
            'transaction_date' => $this->faker->dateTime()
            
        ];
    }
}
