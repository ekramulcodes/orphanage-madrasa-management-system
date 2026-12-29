<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Branch;
use App\Models\CmsPost;
use App\Models\ContactMessage;
use App\Models\Module;
use App\Support\BanglaNumeral;
use App\Support\HijriDate;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MadrasaOverviewWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $branchCount = Branch::query()->where('is_active', true)->count();
        $enabledModules = Module::query()->where('is_enabled', true)->count();
        $totalModules = Module::query()->count();
        $publishedPosts = CmsPost::query()->where('is_published', true)->count();
        $unreadMessages = ContactMessage::query()->where('status', 'new')->count();

        return [
            Stat::make(
                app()->getLocale() === 'bn' ? 'আজকের হিজরি তারিখ' : 'Today (Hijri)',
                HijriDate::format()
            )->description(BanglaNumeral::formatDate(now(), includeWeekday: true))
                ->color('success'),

            Stat::make(
                app()->getLocale() === 'bn' ? 'সক্রিয় শাখা' : 'Active Campuses',
                BanglaNumeral::localize($branchCount)
            )->description(app()->getLocale() === 'bn' ? 'মাল্টি-ব্রাঞ্চ সক্রিয়' : 'Multi-branch enabled')
                ->color('primary'),

            Stat::make(
                app()->getLocale() === 'bn' ? 'সক্রিয় মডিউল' : 'Enabled Modules',
                BanglaNumeral::localize($enabledModules).' / '.BanglaNumeral::localize($totalModules)
            )->description(app()->getLocale() === 'bn' ? 'সিস্টেম থেকে নিয়ন্ত্রণযোগ্য' : 'Configurable from System')
                ->color('warning'),

            Stat::make(
                app()->getLocale() === 'bn' ? 'প্রকাশিত নোটিশ ও সংবাদ' : 'Published Notices & News',
                BanglaNumeral::localize($publishedPosts)
            )->description((app()->getLocale() === 'bn' ? 'নতুন যোগাযোগ বার্তা: ' : 'New contact messages: ').BanglaNumeral::localize($unreadMessages))
                ->color($unreadMessages > 0 ? 'danger' : 'success'),
        ];
    }
}
