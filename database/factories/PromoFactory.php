<?php

namespace Database\Factories;

use App\Models\Outlet;
use App\Models\Promo;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PromoFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Promo::class;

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
            'end_date' => $this->faker->dateTime()
        ];
    }
}
