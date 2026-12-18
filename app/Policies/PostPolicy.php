<?php

namespace App\Policies;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Models\User;

/**
 * Administrateur : tout. Rédacteur : crée et modifie ses brouillons, sans publier.
 */
class PostPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function view(User $user, Post $post): bool
    {
        return $user->isAdmin() || $post->author_id === $user->id;
    }

    public function update(User $user, Post $post): bool
    {
        return $user->isAdmin() || ($post->author_id === $user->id && $post->status === PostStatus::Draft);
    }

    public function delete(User $user, Post $post): bool
    {
        return $this->update($user, $post);
    }

    public function publish(User $user): bool
    {
        return $user->isAdmin();
    }
}
