<?php

namespace Database\Factories;


use App\Models\Menu;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class MenuFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Menu::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => Str::random(5),
            'description' => $this->faker->text,
            'is_master' => $this->faker->randomNumber(),
            'navigation_to' => Str::random(5)
        ];
    }
}
