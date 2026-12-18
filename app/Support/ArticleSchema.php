<?php

namespace App\Support;

use App\Models\Post;

/**
 * Données structurées « Article » d'un article du blog.
 */
final class ArticleSchema
{
    /**
     * @return array<string, mixed>
     */
    public static function for(Post $post): array
    {
        $schema = [
            '@type' => 'Article',
            'headline' => $post->title,
            'description' => $post->seo_description ?: $post->excerpt,
            'url' => $post->url(),
            'mainEntityOfPage' => $post->url(),
            'inLanguage' => 'fr',
            'datePublished' => $post->published_at?->toIso8601String(),
            'dateModified' => ($post->contentDate() ?? $post->updated_at)?->toIso8601String(),
            'author' => array_filter([
                '@type' => 'Person',
                'name' => $post->author->name,
                'url' => $post->author->slug ? route('authors.show', $post->author) : null,
            ]),
            'publisher' => ['@id' => url('/').'#organization'],
            'articleSection' => $post->category->name,
        ];

        if ($post->cover !== null) {
            $schema['image'] = [
                '@type' => 'ImageObject',
                'url' => $post->cover->url(),
                'width' => $post->cover->width,
                'height' => $post->cover->height,
            ];
        }

        return $schema;
    }
}
