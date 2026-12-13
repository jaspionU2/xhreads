<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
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
        $title = fake()->unique()->sentence(6);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::random(8),
            'excerpt' => fake()->sentence(12),
            'body' => fake()->paragraphs(3, true),
            'likes' => fake()->numberBetween(0, 100),
            'status' => 'publicado',
            'user_id' => User::factory(),
        ];
    }
}
