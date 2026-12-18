<?php

namespace Database\Factories;

use App\Enums\PostStatus;
use App\Enums\PostType;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Article publié par défaut.
 *
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = rtrim(fake()->unique()->sentence(5), '.');

        return [
            'type' => PostType::Article,
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => fake()->sentence(12),
            'body_html' => collect(range(1, 4))->map(fn (): string => '<p>'.fake()->paragraph().'</p>')->implode(''),
            'category_id' => Category::factory(),
            'author_id' => User::factory(),
            'status' => PostStatus::Published,
            'published_at' => now()->subDay(),
            'reading_time' => 3,
        ];
    }

    public function draft(): static
    {
        return $this->state(['status' => PostStatus::Draft, 'published_at' => null]);
    }

    public function scheduled(): static
    {
        return $this->state(['status' => PostStatus::Published, 'published_at' => now()->addWeek()]);
    }
}
