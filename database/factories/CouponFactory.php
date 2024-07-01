<?php

namespace Database\Factories;

use App\Models\Coupon;
use App\Models\Outlet;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CouponFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Coupon::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'outlet_id' => Outlet::factory(),
            'name' => Str::random(5),
            'description' => $this->faker->text,
            'start_date' => $this->faker->dateTime(),
            'end_date' => $this->faker->dateTime(),
            'amount' => $this->faker->randomDigit
        ];
    }
}
