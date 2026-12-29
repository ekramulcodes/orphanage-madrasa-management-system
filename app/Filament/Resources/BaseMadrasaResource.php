<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Support\ModuleRegistry;
use Filament\Resources\Resource;

/**
 * Base Filament resource that automatically removes itself from navigation and blocks access
 * whenever its owning module is toggled off in System -> Module Manager.
 */
abstract class BaseMadrasaResource extends Resource
{
    abstract public static function moduleKey(): string;

    public static function shouldRegisterNavigation(): bool
    {
        if (! app(ModuleRegistry::class)->isEnabled(static::moduleKey())) {
            return false;
        }

        return parent::shouldRegisterNavigation();
    }

    public static function canAccess(): bool
    {
        if (! app(ModuleRegistry::class)->isEnabled(static::moduleKey())) {
            return false;
        }

        return parent::canAccess();
    }
}
