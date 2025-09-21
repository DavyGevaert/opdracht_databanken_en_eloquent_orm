<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'title' => $this->faker->words($this->faker->numberBetween(1, 4), true),
            'introduction' => $this->faker->text(),            
            'content' => $this->faker->text(),
            'featured' => $this->faker->boolean(50),
            'created_at' => $this->faker->dateTimeInInterval('-52 week', '-25 week'),
            'updated_at' => $this->faker->dateTimeInInterval('-24 week', '-1 week')
        ];
    }
}
