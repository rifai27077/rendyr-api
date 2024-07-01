<?php

namespace Database\Factories;

use App\Models\Outlet;
use App\Models\Vehicle;
use App\Models\VehicleType;
use Illuminate\Database\Eloquent\Factories\Factory;

class VehicleFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Vehicle::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'outlet_id' => Outlet::factory(),
            'vehicle_type_id' => VehicleType::factory(),
            'name' => $this->faker->colorName,
            'description' => $this->faker->text,
        ];
    }
}
