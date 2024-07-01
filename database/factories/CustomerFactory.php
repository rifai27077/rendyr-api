<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\CustomerType;
use App\Models\Outlet;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CustomerFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Customer::class;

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
            'code' => Str::random(8),
            'name' => $this->faker->firstName,
            'address' => $this->faker->address,
            'phone' => $this->faker->tollFreePhoneNumber,
            'description' => $this->faker->text,
        ];
    }
}
