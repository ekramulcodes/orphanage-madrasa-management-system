<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Module extends Model
{
    use LogsActivity;

    protected $fillable = [
        'key',
        'code',
        'name_bn',
        'name_en',
        'description_bn',
        'description_en',
        'is_enabled',
        'is_core',
        'depends_on',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'is_core' => 'boolean',
            'depends_on' => 'array',
            'sort_order' => 'integer',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['is_enabled'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    public function localizedName(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'bn' ? $this->name_bn : $this->name_en;
    }

    public function localizedDescription(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return (string) ($locale === 'bn' ? $this->description_bn : $this->description_en);
    }
}
