<?php

namespace Database\Factories;

use App\Models\Tool;
use App\Models\ToolSuggestion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Suggestion active vers un outil publié.
 *
 * @extends Factory<ToolSuggestion>
 */
class ToolSuggestionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tool_id' => Tool::factory(),
            'phrase' => fake()->sentence(),
            'target_tool_id' => Tool::factory(),
            'is_active' => true,
            'position' => 0,
        ];
    }
}
