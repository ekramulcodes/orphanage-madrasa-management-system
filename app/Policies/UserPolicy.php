<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class UserPolicy extends BaseMadrasaPolicy
{
    protected function moduleKey(): string
    {
        return 'system';
    }

    protected function permissionPrefix(): string
    {
        return 'system.users';
    }

    public function delete(User $user, Model $model): bool
    {
        if ($model instanceof User && $user->id === $model->id) {
            return false;
        }

        return parent::delete($user, $model);
    }
}
