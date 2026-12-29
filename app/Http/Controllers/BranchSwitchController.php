<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\User;
use App\Support\BranchContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BranchSwitchController extends Controller
{
    public function __invoke(Request $request, BranchContext $branchContext): RedirectResponse
    {
        /** @var User|null $user */
        $user = $request->user();

        abort_unless($user !== null && $user->canViewAllBranches(), 403);

        $branchId = $request->input('branch_id');

        if ($branchId === 'all') {
            $branchContext->setActiveBranch('all');
        } else {
            $branch = Branch::query()->where('is_active', true)->findOrFail($branchId);
            $branchContext->setActiveBranch($branch->id);
        }

        return back();
    }
}
