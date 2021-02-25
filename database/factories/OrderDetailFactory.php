<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Outlet;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderDetailFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = OrderDetail::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'outlet_id' => Outlet::factory(),
            'order_id' => Order::factory(),
            'product_id' => Product::factory(),
            'product_name' => $this->faker->colorName,
            'quantity' => $this->faker->numberBetween(1, 4),
            'amount' => $this->faker->numberBetween(5000, 20000),
            'total_amount' => $this->faker->numberBetween(5000, 20000),
            'description' => $this->faker->text,
        ];
    }
}
