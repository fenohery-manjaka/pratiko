<?php

namespace App\Policies;

use App\Models\Media;
use App\Models\User;

/**
 * Tout compte du CMS envoie et utilise des images ; seul l'administrateur ou
 * l'auteur de l'envoi les modifie ou les supprime.
 */
class MediaPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Media $media): bool
    {
        return $user->isAdmin() || $media->uploaded_by === $user->id;
    }

    public function delete(User $user, Media $media): bool
    {
        return $this->update($user, $media);
    }
}
