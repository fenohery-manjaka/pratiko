<?php

namespace App\Enums;

enum PostIdeaStatus: string
{
    case Todo = 'todo';
    case Writing = 'writing';
    case Done = 'done';

    public function label(): string
    {
        return match ($this) {
            self::Todo => 'À écrire',
            self::Writing => 'En cours',
            self::Done => 'Publié',
        };
    }
}
