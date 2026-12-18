<?php

namespace App\Enums;

/**
 * Rôles du CMS. Les droits fins sont dans les Policies.
 */
enum Role: string
{
    case Admin = 'admin';
    case Editor = 'editor';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrateur',
            self::Editor => 'Rédacteur',
        };
    }
}
