<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Support\ModuleRegistry;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Interactive Role & Permission Matrix UI for Super Admin.
 * Automatically filters out permissions belonging to disabled modules.
 */
class RolePermissionMatrixPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-shield-check';

    protected static ?int $navigationSort = 60;

    protected string $view = 'filament.pages.role-permission-matrix';

    public static function getNavigationGroup(): ?string
    {
        return __('madrasa.nav.system');
    }

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'bn' ? 'রোল ও পারমিশন ম্যাট্রিক্স' : 'Role & Permission Matrix';
    }

    public function getTitle(): string
    {
        return static::getNavigationLabel();
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->can('system.roles.manage') ?? false;
    }

    /**
     * @return Collection<int, Role>
     */
    public function getRolesProperty(): Collection
    {
        return Role::query()->with('permissions')->orderBy('id')->get();
    }

    /**
     * @return array<string, list<Permission>>
     */
    public function getGroupedPermissionsProperty(): array
    {
        $registry = app(ModuleRegistry::class);
        $permissions = Permission::query()->orderBy('name')->get();
        $grouped = [];

        foreach ($permissions as $permission) {
            $prefix = explode('.', $permission->name)[0];

            if ($prefix !== 'child_protection' && $prefix !== 'system' && ! $registry->isEnabled($prefix)) {
                continue;
            }

            $grouped[$prefix][] = $permission;
        }

        return $grouped;
    }

    public function togglePermission(int $roleId, int $permissionId): void
    {
        abort_unless(static::canAccess(), 403);

        $role = Role::query()->findOrFail($roleId);

        if ($role->name === 'Super Admin') {
            Notification::make()
                ->title('Super Admin always retains all permissions.')
                ->warning()
                ->send();

            return;
        }

        $permission = Permission::query()->findOrFail($permissionId);

        if ($role->hasPermissionTo($permission)) {
            $role->revokePermissionTo($permission);
        } else {
            $role->givePermissionTo($permission);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        activity()
            ->causedBy(auth()->user())
            ->withProperties(['role' => $role->name, 'permission' => $permission->name])
            ->log('Toggled role permission');

        Notification::make()
            ->title("Updated {$role->name} -> {$permission->name}")
            ->success()
            ->send();
    }
}
