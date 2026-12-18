<?php

namespace Database\Factories;

use App\Enums\PostIdeaStatus;
use App\Models\PostIdea;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PostIdea>
 */
class PostIdeaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'question' => rtrim(fake()->sentence(), '.').' ?',
            'keyword' => fake()->words(3, true),
            'status' => PostIdeaStatus::Todo,
        ];
    }
}
