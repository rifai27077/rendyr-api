<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Coupon;
use App\Models\Workstate;
use App\Models\Customer;
use App\Models\CustomerType;
use App\Models\Outlet;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OrderFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Order::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'outlet_id' => Outlet::factory(),
            'customer_type_id' => CustomerType::factory(),
            'customer_id' => Customer::factory(),
            'coupon_id' => Coupon::factory(),
            'workstate_id' => Workstate::factory(),
            'code' => Str::random(8),
            'company_name' => $this->faker->company,
            'customer_type_name' => Str::random(5),
            'customer_name' => $this->faker->firstName,
            'coupon_name' => $this->faker->colorName,
            'workstate_name' => Str::random(5),
            'is_delivery' => $this->faker->numberBetween(1, 3),
            'description' => $this->faker->text,
        ];
    }
}
