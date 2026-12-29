<?php

declare(strict_types=1);

namespace App\Models\Concerns;

trait HasLocalizedAttributes
{
    public function localized(string $attribute, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $primary = $this->getAttribute("{$attribute}_{$locale}");

        if (is_string($primary) && $primary !== '') {
            return $primary;
        }

        $fallbackLocale = $locale === 'bn' ? 'en' : 'bn';
        $fallback = $this->getAttribute("{$attribute}_{$fallbackLocale}");

        return is_string($fallback) ? $fallback : '';
    }
}
