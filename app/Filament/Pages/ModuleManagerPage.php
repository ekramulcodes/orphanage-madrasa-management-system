<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Models\Module;
use App\Support\ModuleRegistry;
use DomainException;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Collection;

class ModuleManagerPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?int $navigationSort = 50;

    protected string $view = 'filament.pages.module-manager';

    public static function getNavigationGroup(): ?string
    {
        return __('madrasa.nav.system');
    }

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'bn' ? 'মডিউল নিয়ন্ত্রণ' : 'Module Toggles';
    }

    public function getTitle(): string
    {
        return static::getNavigationLabel();
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->can('system.modules.manage') ?? false;
    }

    /**
     * @return Collection<int, Module>
     */
    public function getModulesProperty(): Collection
    {
        return Module::query()->orderBy('sort_order')->get();
    }

    public function toggleModule(string $moduleKey, ModuleRegistry $registry): void
    {
        abort_unless(static::canAccess(), 403);

        $module = Module::query()->where('key', $moduleKey)->firstOrFail();

        try {
            $registry->setEnabled($moduleKey, ! $module->is_enabled);

            Notification::make()
                ->title(__('madrasa.modules.toggled_success'))
                ->success()
                ->send();
        } catch (DomainException $e) {
            Notification::make()
                ->title($e->getMessage())
                ->danger()
                ->send();
        }
    }
}
