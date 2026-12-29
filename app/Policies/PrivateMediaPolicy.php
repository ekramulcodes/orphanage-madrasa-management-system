<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\PrivateMedia;
use App\Models\User;

/**
 * Enforces mandatory child protection & branch isolation on private/sensitive files.
 */
class PrivateMediaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('child_protection.view_sensitive_files');
    }

    public function view(User $user, PrivateMedia $media): bool
    {
        if (! $user->is_active) {
            return false;
        }

        // Never allow Donors or Collection Agents to view sensitive student/staff files
        if ($user->hasAnyRole(['Donor', 'Donation Collector', 'Storekeeper'])) {
            return false;
        }

        if (! $user->can('child_protection.view_sensitive_files')) {
            return false;
        }

        // Enforce branch isolation for non-global users
        if (! $user->canViewAllBranches() && $media->branch_id !== null && $user->branch_id !== $media->branch_id) {
            return false;
        }

        return true;
    }

    public function delete(User $user, PrivateMedia $media): bool
    {
        return $user->can('child_protection.manage_sensitive_files');
    }
}
