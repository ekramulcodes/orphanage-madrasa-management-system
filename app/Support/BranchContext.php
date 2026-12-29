<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

final class BranchContext
{
    public const string SESSION_KEY = 'madrasa.active_branch_id';

    public function activeBranchId(): ?int
    {
        /** @var User|null $user */
        $user = Auth::user();

        if ($user === null) {
            return $this->defaultBranchId();
        }

        if ($user->canViewAllBranches()) {
            $sessionBranch = session(self::SESSION_KEY);

            if ($sessionBranch === 'all') {
                return null;
            }

            if (is_numeric($sessionBranch)) {
                return (int) $sessionBranch;
            }

            return null;
        }

        return $user->branch_id ?? $this->defaultBranchId();
    }

    public function setActiveBranch(int|string|null $branchId): void
    {
        if ($branchId === null || $branchId === 'all') {
            session([self::SESSION_KEY => 'all']);

            return;
        }

        session([self::SESSION_KEY => (int) $branchId]);
    }

    public function defaultBranchId(): ?int
    {
        return Branch::query()
            ->where('is_active', true)
            ->orderByDesc('is_main')
            ->orderBy('id')
            ->value('id');
    }

    public function activeBranch(): ?Branch
    {
        $id = $this->activeBranchId();

        return $id ? Branch::query()->find($id) : null;
    }
}
