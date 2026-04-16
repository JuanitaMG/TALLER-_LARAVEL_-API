<?php

namespace Database\Factories;

use App\Models\Phone;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Phone>
 */
class PhoneFactory extends Factory
{
    protected $model = Phone::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'phone_brand' => $this->faker->company(),
            'phone_model' => $this->faker->word(),
            'phone_price' => $this->faker->numberBetween(500, 5000),
            'phone_display_size' => $this->faker->numberBetween(5, 7),
            'phone_is_smartphone' => $this->faker->boolean(),

            
            'category_id' => Category::inRandomOrder()->first()->id,

            
            'barcode' => $this->faker->bothify('##??###??##'),
        ];
    }
}