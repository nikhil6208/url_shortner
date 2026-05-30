<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Company;
use App\Models\Invitation;
use App\Models\User;

class InvitationPolicy
{
    /**
     * Only a SuperAdmin can create a brand new company and invite its first Admin.
     */
    public function inviteToNewCompany(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    /**
     * Determine whether the user can invite someone (with the given role)
     * into the given company.
     *
     * - SuperAdmin: any company, any role
     * - Admin: only their own company, only Admin or Member
     */
    public function inviteToCompany(User $user, Company $company, Role $role): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if (! $user->isAdmin()) {
            return false;
        }

        if ($user->company_id !== $company->id) {
            return false;
        }

        return in_array($role, [Role::Admin, Role::Member], true);
    }

    /**
     * Whether the user can revoke a pending invitation.
     */
    public function delete(User $user, Invitation $invitation): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->isAdmin() && $user->company_id === $invitation->company_id;
    }

    /**
     * Whether the user can list invitations for a company.
     */
    public function viewAny(User $user, Company $company): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->isAdmin() && $user->company_id === $company->id;
    }
}
