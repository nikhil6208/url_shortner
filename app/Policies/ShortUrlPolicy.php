<?php

namespace App\Policies;

use App\Models\ShortUrl;
use App\Models\User;

class ShortUrlPolicy
{
    /**
     * Anyone except SuperAdmin can list (their scoped) short URLs.
     */
    public function viewAny(User $user): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return ($user->isAdmin() || $user->isMember()) && $user->company_id !== null;
    }

    /**
     * Scope-aware view permission.
     *
     * - SuperAdmin: any
     * - Admin: same company
     * - Member: only their own
     */
    public function view(User $user, ShortUrl $shortUrl): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isAdmin()) {
            return $user->company_id === $shortUrl->company_id;
        }

        if ($user->isMember()) {
            return $user->id === $shortUrl->user_id;
        }

        return false;
    }

    /**
     * Admins and Members (with a company) can create short URLs. SuperAdmin cannot.
     */
    public function create(User $user): bool
    {
        if ($user->isSuperAdmin()) {
            return false;
        }

        return ($user->isAdmin() || $user->isMember()) && $user->company_id !== null;
    }

    public function delete(User $user, ShortUrl $shortUrl): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isAdmin()) {
            return $user->company_id === $shortUrl->company_id;
        }

        if ($user->isMember()) {
            return $user->id === $shortUrl->user_id;
        }

        return false;
    }
}
