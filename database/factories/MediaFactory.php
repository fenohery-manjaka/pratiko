<?php

namespace Database\Factories;

use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Media>
 */
class MediaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->uuid();

        return [
            'disk' => 'public',
            'path' => "media/test/{$name}.webp",
            'alt' => fake()->sentence(4),
            'width' => 1600,
            'height' => 900,
            'mime' => 'image/webp',
            'size' => 120000,
            'variants' => [
                'card' => ['path' => "media/test/{$name}-card.webp", 'width' => 640, 'height' => 360],
            ],
        ];
    }
}
