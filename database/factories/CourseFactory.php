<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->randomElement([
                'php laravel',
                'python',
                'CSS & javascript',
                'HTML',
                'web development',
            ]),
            'description' => fake()->text(),
            'price' => fake()->numberBetween(1000, 5000),
            'duration' => fake()->numberBetween(10, 50),
        ];
    }
}
