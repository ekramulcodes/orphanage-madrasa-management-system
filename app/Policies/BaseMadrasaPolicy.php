<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use App\Support\ModuleRegistry;
use Illuminate\Database\Eloquent\Model;

abstract class BaseMadrasaPolicy
{
    abstract protected function moduleKey(): string;

    protected function permissionPrefix(): string
    {
        return $this->moduleKey();
    }

    protected function moduleEnabled(): bool
    {
        return app(ModuleRegistry::class)->isEnabled($this->moduleKey());
    }

    public function viewAny(User $user): bool
    {
        return $this->moduleEnabled() && $user->can("{$this->permissionPrefix()}.view");
    }

    public function view(User $user, Model $model): bool
    {
        return $this->moduleEnabled() && $user->can("{$this->permissionPrefix()}.view");
    }

    public function create(User $user): bool
    {
        return $this->moduleEnabled() && $user->can("{$this->permissionPrefix()}.create");
    }

    public function update(User $user, Model $model): bool
    {
        return $this->moduleEnabled() && $user->can("{$this->permissionPrefix()}.update");
    }

    public function delete(User $user, Model $model): bool
    {
        return $this->moduleEnabled() && $user->can("{$this->permissionPrefix()}.delete");
    }
}
