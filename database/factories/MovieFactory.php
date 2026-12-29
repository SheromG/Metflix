<?php

namespace Database\Factories;

use App\Models\Movie;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Movie> */
class MovieFactory extends Factory
{
    public function definition(): array
    {
        return [
            'imdb_id' => 'tt'.fake()->unique()->numerify('########'),
            'name' => fake()->sentence(3),
            'description' => fake()->sentence(),
            'released_on' => today()->toDateString(),
            'format' => Movie::REGULAR,
            'price' => Movie::REGULAR_PRICE,
            'is_current' => true,
            'is_hidden' => false,
        ];
    }
}
