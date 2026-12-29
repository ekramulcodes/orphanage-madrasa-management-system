<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Models\SensitiveFileAccessLog;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Activitylog\Models\Activity;

class AuditLogPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?int $navigationSort = 70;

    protected string $view = 'filament.pages.audit-log';

    public string $activeTab = 'activity';

    public static function getNavigationGroup(): ?string
    {
        return __('madrasa.nav.system');
    }

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'bn' ? 'অডিট ও ফাইল অ্যাক্সেস লগ' : 'Audit & File Access Logs';
    }

    public function getTitle(): string
    {
        return static::getNavigationLabel();
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->can('system.audit.view') ?? false;
    }

    /**
     * @return Collection<int, Activity>
     */
    public function getActivitiesProperty(): Collection
    {
        return Activity::query()
            ->with('causer')
            ->latest('id')
            ->limit(100)
            ->get();
    }

    /**
     * @return Collection<int, SensitiveFileAccessLog>
     */
    public function getFileLogsProperty(): Collection
    {
        return SensitiveFileAccessLog::query()
            ->with(['media', 'user'])
            ->latest('viewed_at')
            ->limit(100)
            ->get();
    }
}
