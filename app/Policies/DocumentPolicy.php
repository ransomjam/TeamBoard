<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Document $document): bool
    {
        return $user->is_active;
    }

    public function download(User $user, Document $document): bool
    {
        return $user->is_active;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function delete(User $user, Document $document): bool
    {
        return $user->is_active && ($user->isAdministrator() || $document->user_id === $user->id);
    }
}
