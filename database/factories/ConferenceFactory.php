<?php

namespace Database\Factories;

use App\Models\Conference;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Conference>
 */
class ConferenceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(3),
            'date' => fake()->dateTimeBetween('-1 year', '+1 year')->format('Y-m-d'),
            'address' => fake()->streetAddress().', '.fake()->city(),
            'country' => fake()->randomElement(array_keys(trans('conferences.countries'))),
            'participants_count' => fake()->numberBetween(20, 800),
        ];
    }
}
