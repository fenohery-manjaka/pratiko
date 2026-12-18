<?php

namespace Database\Factories;

use App\Models\Tool;
use App\Models\ToolFaq;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ToolFaq>
 */
class ToolFaqFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tool_id' => Tool::factory(),
            'question' => rtrim(fake()->sentence(), '.').' ?',
            'answer_html' => '<p>'.fake()->sentence().'</p>',
            'position' => 0,
        ];
    }
}
