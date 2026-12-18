<?php

namespace App\Enums;

enum PostType: string
{
    case Article = 'article';
    case Tutorial = 'tutorial';
    case Guide = 'guide';

    public function label(): string
    {
        return match ($this) {
            self::Article => 'Article réponse',
            self::Tutorial => 'Tutoriel pas à pas',
            self::Guide => 'Guide pilier',
        };
    }
}
