<?php

namespace App\Support;

use App\Enums\PostIdeaStatus;
use App\Enums\PostStatus;
use App\Enums\PostType;
use App\Enums\Role;
use App\Models\Category;
use App\Models\Tool;

/**
 * Listes de choix ({value, label}) pour les formulaires du CMS.
 */
final class Options
{
    /**
     * @return list<array{value: int, label: string}>
     */
    public static function categories(): array
    {
        return array_values(Category::query()->orderBy('position')->orderBy('name')->get(['id', 'name'])
            ->map(fn (Category $category): array => ['value' => $category->id, 'label' => $category->name])
            ->all());
    }

    /**
     * @return list<array{value: int, label: string}>
     */
    public static function tools(): array
    {
        return array_values(Tool::query()->orderBy('position')->orderBy('name')->get(['id', 'name'])
            ->map(fn (Tool $tool): array => ['value' => $tool->id, 'label' => $tool->name])
            ->all());
    }

    /**
     * @param  list<PostType|PostStatus|PostIdeaStatus|Role>  $cases
     * @return list<array{value: string|int, label: string}>
     */
    public static function fromEnum(array $cases): array
    {
        return array_map(fn ($case): array => ['value' => $case->value, 'label' => $case->label()], $cases);
    }
}
