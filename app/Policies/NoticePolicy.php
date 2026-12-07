<?php

namespace App\Policies;

use App\Enums\NoticeStatus;
use App\Models\Notice;
use App\Models\User;

class NoticePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Notice $notice): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->isAdministrator() || $notice->user_id === $user->id) {
            return true;
        }

        $isExpired = $notice->expires_at !== null && $notice->expires_at->lt(today());

        return $notice->status === NoticeStatus::Published
            && $notice->published_at !== null
            && $notice->published_at->lte(now())
            && ! $isExpired;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function update(User $user, Notice $notice): bool
    {
        return $user->is_active && ($user->isAdministrator() || $notice->user_id === $user->id);
    }

    public function delete(User $user, Notice $notice): bool
    {
        return $user->is_active && ($user->isAdministrator() || $notice->user_id === $user->id);
    }
}
