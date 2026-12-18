<?php

namespace App\Services;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Enregistre un article : HTML nettoyé, droits de publication, dates,
 * temps de lecture et redirection 301 si l'adresse d'un article publié change.
 */
class PostPublisher
{
    public function __construct(
        private HtmlSanitizer $sanitizer,
        private RedirectManager $redirects,
    ) {}

    /**
     * @param  array<string, mixed>  $data  Données validées (StorePostRequest).
     */
    public function save(Post $post, array $data, User $actor): Post
    {
        return DB::transaction(function () use ($post, $data, $actor): Post {
            $wasPublished = $post->exists && $post->isPublished();
            $oldPath = $post->exists ? $post->path() : null;
            $oldBody = $post->body_html;

            $data['body_html'] = $this->sanitizer->clean($data['body_html'] ?? '');
            $data['reading_time'] = HtmlSanitizer::readingTime($data['body_html']);

            if (! $actor->can('publish', Post::class)) {
                $data['status'] = $post->exists ? $post->status->value : PostStatus::Draft->value;
            }

            $post->fill($data);

            if (! $post->exists) {
                $post->author_id = $actor->id;
            }

            if ($post->status === PostStatus::Published && $post->published_at === null) {
                $post->published_at = now();
            }

            if ($wasPublished && $oldBody !== $post->body_html) {
                $post->updated_content_at = now();
            }

            $post->save();
            $post->load('category');

            if ($wasPublished && $oldPath !== null) {
                $this->redirects->record($oldPath, $post->path());
            }

            return $post;
        });
    }
}
