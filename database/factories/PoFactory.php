<?php

namespace Database\Factories;

use App\Models\Outlet;
use App\Models\Po;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PoFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Po::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'outlet_id' => Outlet::factory(),
            'product_id' => Product::factory(),
            'po_date' => $this->faker->dateTime,
            'po_number' => Str::random(8),
            'quantity' => $this->faker->numberBetween(1, 3),
            'unit_price' => $this->faker->numberBetween(4000, 10000),
            'total_amount' => $this->faker->numberBetween(5000, 20000),
        ];
    }
}
