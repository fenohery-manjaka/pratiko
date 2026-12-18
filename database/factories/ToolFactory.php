<?php

namespace Database\Factories;

use App\Models\Tool;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Tool>
 */
class ToolFactory extends Factory
{
    /**
     * Outil publié par défaut.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Calcul '.fake()->unique()->word().' '.fake()->word();

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'component_key' => 'escalier',
            'summary' => fake()->sentence(),
            'intro_html' => '<p>'.fake()->paragraph().'</p>',
            'howto_html' => '<p>'.fake()->paragraph().'</p>',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ];
    }

    public function draft(): static
    {
        return $this->state(['is_published' => false, 'published_at' => null]);
    }

    public function scheduled(): static
    {
        return $this->state(['is_published' => true, 'published_at' => now()->addWeek()]);
    }
}
