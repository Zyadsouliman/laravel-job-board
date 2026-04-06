<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{

    protected$model = \App\Models\Post::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => Str::uuid()->toString(), // Generate a UUID for the primary key
            'title' => $this->faker->sentence(), 
            'content' => $this->faker->paragraph(),
            'author' => $this->faker->name(),
            'published' => $this->faker->boolean(),
        ];
    }
}
