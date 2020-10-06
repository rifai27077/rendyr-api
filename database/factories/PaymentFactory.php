<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Outlet;
use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PaymentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Payment::class;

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
            'payment_method_id' => 1,
            'customer_id' => Customer::factory(),
            'code' => Str::random(8),
            'payment_type_name' => Str::random(5),
            'payment_method_name' => Str::random(5),
            'customer_name' => $this->faker->firstName,
            'amount' => $this->faker->numberBetween(10000, 50000),
        ];
    }
}
