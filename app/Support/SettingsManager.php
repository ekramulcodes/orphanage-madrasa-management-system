<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;
use Throwable;

final class SettingsManager
{
    private const string CACHE_PREFIX = 'madrasa.settings.';

    /** @var array<string, mixed> */
    private array $memory = [];

    public function get(string $group, string $key, mixed $default = null, ?int $branchId = null): mixed
    {
        $cacheKey = self::CACHE_PREFIX.($branchId ?? 'global').".{$group}.{$key}";

        if (array_key_exists($cacheKey, $this->memory)) {
            return $this->memory[$cacheKey];
        }

        if (! Schema::hasTable('settings')) {
            return $default;
        }

        $value = Cache::remember($cacheKey, 3600, static function () use ($group, $key, $branchId, $default): mixed {
            $query = Setting::query()
                ->where('group', $group)
                ->where('key', $key);

            $record = null;

            if ($branchId !== null) {
                $record = (clone $query)->where('branch_id', $branchId)->first();
            }

            if ($record === null) {
                $record = (clone $query)->whereNull('branch_id')->first();
            }

            if ($record === null) {
                return $default;
            }

            $raw = $record->value;

            if ($record->is_encrypted && is_string($raw) && $raw !== '') {
                try {
                    $raw = Crypt::decryptString($raw);
                } catch (Throwable) {
                    return $default;
                }
            }

            return match ($record->type) {
                'bool', 'boolean' => filter_var($raw, FILTER_VALIDATE_BOOLEAN),
                'int', 'integer' => (int) $raw,
                'float' => (float) $raw,
                'json', 'array' => is_string($raw) ? json_decode($raw, true) : $raw,
                default => $raw ?? $default,
            };
        });

        $this->memory[$cacheKey] = $value;

        return $value;
    }

    public function set(
        string $group,
        string $key,
        mixed $value,
        string $type = 'string',
        bool $encrypt = false,
        ?int $branchId = null,
    ): Setting {
        $stored = match ($type) {
            'json', 'array' => json_encode($value, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            'bool', 'boolean' => $value ? '1' : '0',
            default => $value === null ? null : (string) $value,
        };

        if ($encrypt && is_string($stored) && $stored !== '') {
            $stored = Crypt::encryptString($stored);
        }

        $setting = Setting::query()->updateOrCreate(
            [
                'branch_id' => $branchId,
                'group' => $group,
                'key' => $key,
            ],
            [
                'value' => $stored,
                'type' => $type,
                'is_encrypted' => $encrypt,
            ]
        );

        $this->forget($group, $key, $branchId);

        return $setting;
    }

    public function getLocalized(string $group, string $baseKey, string $default = '', ?int $branchId = null): string
    {
        $locale = app()->getLocale();
        $primary = $this->get($group, "{$baseKey}_{$locale}", null, $branchId);

        if (is_string($primary) && $primary !== '') {
            return $primary;
        }

        $fallbackLocale = $locale === 'bn' ? 'en' : 'bn';
        $fallback = $this->get($group, "{$baseKey}_{$fallbackLocale}", $default, $branchId);

        return is_string($fallback) ? $fallback : $default;
    }

    public function forget(string $group, string $key, ?int $branchId = null): void
    {
        $cacheKey = self::CACHE_PREFIX.($branchId ?? 'global').".{$group}.{$key}";
        unset($this->memory[$cacheKey]);
        Cache::forget($cacheKey);
    }

    public function flushMemory(): void
    {
        $this->memory = [];
    }
}
