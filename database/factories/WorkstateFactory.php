<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Outlet;
use App\Models\Workstate;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class WorkstateFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Workstate::class;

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
        ];
    }
}
