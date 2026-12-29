<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Branch extends Model
{
    use HasFactory;
    use LogsActivity;

    protected $fillable = [
        'code',
        'name_bn',
        'name_en',
        'address_bn',
        'address_en',
        'phone',
        'email',
        'registration_no',
        'is_main',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_main' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    public function localizedName(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'bn' ? $this->name_bn : $this->name_en;
    }

    public function localizedAddress(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return (string) ($locale === 'bn' ? ($this->address_bn ?? $this->address_en) : ($this->address_en ?? $this->address_bn));
    }

    /**
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
