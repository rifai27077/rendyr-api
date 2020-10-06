<?php

namespace Database\Factories;

use App\Models\Outlet;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'outlet_id' => Outlet::factory(),
            'product_category_id' => ProductCategory::factory(),
            'product_image_id' => 1,
            'promo_id' => 1,
            'selling_type_id' => $this->faker->numberBetween(1, 2),
            'code' => Str::random(8),
            'name' => Str::random(5),
            'is_sales' => 1,
            'sales_price' => $this->faker->numberBetween(1000, 10000),
            'description' => $this->faker->text,
        ];
    }
}
