<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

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
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(),
            'slug' => $this->faker->unique()->slug(),
            'content' => $this->faker->paragraphs(3, true),
            'excerpt' => $this->faker->paragraph(),
            'cover_image' => $this->faker->imageUrl(),
            'status' => $this->faker->randomElement(['draft', 'published', 'archived']),
            'author_id' => \App\Models\User::factory(),
            'published_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }

    public function published(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'published',
                'published_at' => Carbon::now()->subDay(),
            ];
        });
    }

    public function unpublished(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'draft',
                'published_at' => null,
            ];
        });
    }

    public function video(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ];
        });
    }

    /**
     * Attach category otomatis
     */
    public function withCategories(int $count = 1)
    {
        return $this->afterCreating(function (Post $post) use ($count) {
            $categories = Category::factory()->count($count)->create();
            $post->categories()->attach($categories->pluck('id'));
        });
    }
}
