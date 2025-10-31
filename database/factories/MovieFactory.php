<?php

namespace Database\Factories;

use App\Models\Director;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Movie>
 */
class MovieFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph,
            'release_date' => $this->faker->date(),
            'duration' => $this->faker->numberBetween(80, 180),
            'director_id' => Director::factory(),
            'rating' => $this->faker->randomFloat(1, 1, 10),
            'synopsis' => $this->faker->paragraph(3),
        ];
    }
}
