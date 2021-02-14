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
            'outlet_id' => 2,
            'name' => Str::random(5),
            'description' => $this->faker->text,
            'is_debit' => $this->faker->numberBetween(0, 1),
            'amount' => 10000,
            'account_balance' => $this->faker->numberBetween(20000, 50000),
            'transaction_date' => $this->faker->dateTime(),   
            'image' => Str::random(5).'.jpg'
        ];
    }
}
