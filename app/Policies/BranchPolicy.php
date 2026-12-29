<?php

declare(strict_types=1);

namespace App\Policies;

class BranchPolicy extends BaseMadrasaPolicy
{
    protected function moduleKey(): string
    {
        return 'system';
    }

    protected function permissionPrefix(): string
    {
        return 'system.branches';
    }
}
