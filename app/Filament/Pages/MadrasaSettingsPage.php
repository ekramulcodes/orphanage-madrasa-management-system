<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Support\SettingsManager;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class MadrasaSettingsPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?int $navigationSort = 40;

    protected string $view = 'filament.pages.madrasa-settings';

    /** @var array<string, mixed> */
    public array $formData = [];

    public static function getNavigationGroup(): ?string
    {
        return __('madrasa.nav.system');
    }

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'bn' ? 'প্রতিষ্ঠান সেটিংস' : 'Institution Settings';
    }

    public function getTitle(): string
    {
        return static::getNavigationLabel();
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->can('system.settings.manage') ?? false;
    }

    public function mount(SettingsManager $settings): void
    {
        $this->formData = [
            'madrasa_name_bn' => (string) $settings->get('general', 'madrasa_name_bn', 'দারুল ইহসান এতিমখানা ও মাদ্রাসা'),
            'madrasa_name_en' => (string) $settings->get('general', 'madrasa_name_en', 'Darul Ihsan Orphanage & Madrasa'),
            'tagline_bn' => (string) $settings->get('general', 'tagline_bn', __('madrasa.app.tagline', [], 'bn')),
            'tagline_en' => (string) $settings->get('general', 'tagline_en', __('madrasa.app.tagline', [], 'en')),
            'address_bn' => (string) $settings->get('general', 'address_bn', ''),
            'address_en' => (string) $settings->get('general', 'address_en', ''),
            'phone' => (string) $settings->get('general', 'phone', ''),
            'whatsapp_number' => (string) $settings->get('general', 'whatsapp_number', ''),
            'email' => (string) $settings->get('general', 'email', ''),
            'dss_registration_no' => (string) $settings->get('general', 'dss_registration_no', ''),
            'board_affiliation_no' => (string) $settings->get('general', 'board_affiliation_no', ''),
            'hijri_date_offset' => (int) $settings->get('general', 'hijri_date_offset', 0),
            'map_embed_url' => (string) $settings->get('general', 'map_embed_url', ''),
            'primary_color' => (string) $settings->get('appearance', 'primary_color', '#0F4C3A'),
            'accent_color' => (string) $settings->get('appearance', 'accent_color', '#C89B3C'),
            'bg_color' => (string) $settings->get('appearance', 'bg_color', '#FAF8F5'),
            'bank_account_info_bn' => (string) $settings->get('payments', 'bank_account_info_bn', ''),
            'bank_account_info_en' => (string) $settings->get('payments', 'bank_account_info_en', ''),
            'bkash_merchant' => (string) $settings->get('payments', 'bkash_merchant', ''),
            'nagad_merchant' => (string) $settings->get('payments', 'nagad_merchant', ''),
            'rocket_merchant' => (string) $settings->get('payments', 'rocket_merchant', ''),
            'show_home_stats' => (bool) $settings->get('homepage', 'show_home_stats', true),
            'stat_orphans' => (int) $settings->get('homepage', 'stat_orphans', 185),
            'stat_huffaz' => (int) $settings->get('homepage', 'stat_huffaz', 340),
            'stat_teachers' => (int) $settings->get('homepage', 'stat_teachers', 28),
            'show_home_notices' => (bool) $settings->get('homepage', 'show_home_notices', true),
            'show_home_news' => (bool) $settings->get('homepage', 'show_home_news', true),
            'show_home_gallery' => (bool) $settings->get('homepage', 'show_home_gallery', true),
            'show_home_testimonials' => (bool) $settings->get('homepage', 'show_home_testimonials', true),
        ];
    }

    public function save(SettingsManager $settings): void
    {
        abort_unless(static::canAccess(), 403);

        $validated = $this->validate([
            'formData.madrasa_name_bn' => ['required', 'string', 'max:255'],
            'formData.madrasa_name_en' => ['required', 'string', 'max:255'],
            'formData.hijri_date_offset' => ['required', 'integer', 'between:-2,2'],
            'formData.primary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'formData.accent_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'formData.bg_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'formData.stat_orphans' => ['required', 'integer', 'min:0'],
            'formData.stat_huffaz' => ['required', 'integer', 'min:0'],
            'formData.stat_teachers' => ['required', 'integer', 'min:0'],
        ]);

        $d = $this->formData;

        foreach ([
            'madrasa_name_bn', 'madrasa_name_en', 'tagline_bn', 'tagline_en',
            'address_bn', 'address_en', 'phone', 'whatsapp_number', 'email',
            'dss_registration_no', 'board_affiliation_no', 'map_embed_url',
        ] as $key) {
            $settings->set('general', $key, $d[$key] ?? '');
        }
        $settings->set('general', 'hijri_date_offset', (int) $d['hijri_date_offset'], 'int');

        foreach (['primary_color', 'accent_color', 'bg_color'] as $key) {
            $settings->set('appearance', $key, $d[$key]);
        }

        foreach (['bank_account_info_bn', 'bank_account_info_en', 'bkash_merchant', 'nagad_merchant', 'rocket_merchant'] as $key) {
            $settings->set('payments', $key, $d[$key] ?? '');
        }

        foreach (['show_home_stats', 'show_home_notices', 'show_home_news', 'show_home_gallery', 'show_home_testimonials'] as $key) {
            $settings->set('homepage', $key, (bool) ($d[$key] ?? false), 'bool');
        }

        foreach (['stat_orphans', 'stat_huffaz', 'stat_teachers'] as $key) {
            $settings->set('homepage', $key, (int) ($d[$key] ?? 0), 'int');
        }

        activity()
            ->causedBy(auth()->user())
            ->withProperties(['keys_updated' => count($d)])
            ->log('Updated institution settings');

        Notification::make()
            ->title(app()->getLocale() === 'bn' ? 'সেটিংস সফলভাবে সংরক্ষিত হয়েছে' : 'Settings saved successfully')
            ->success()
            ->send();
    }
}
