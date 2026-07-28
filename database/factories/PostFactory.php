<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
            return [
            'user_id'=>$this->faker->numberBetween(1,10),
            'category_id'=>$this->faker->numberBetween(1,7),
            'title'=>$this->faker->sentence(),
            'slug'=>$this->faker->slug(),
            'content'=>$this->faker->realText(1000),
            'image'=>$this->faker->imageUrl(),
        ];
    }
}
