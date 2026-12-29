<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Module;
use DomainException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

final class ModuleRegistry
{
    private const string CACHE_KEY = 'madrasa.modules.enabled_map';

    /** @var array<string, bool>|null */
    private ?array $memoryCache = null;

    public function isEnabled(string $moduleKey): bool
    {
        if ($moduleKey === 'system') {
            return true;
        }

        $map = $this->allStates();

        return $map[$moduleKey] ?? true;
    }

    /**
     * @return array<string, bool>
     */
    public function allStates(): array
    {
        if ($this->memoryCache !== null) {
            return $this->memoryCache;
        }

        if (! Schema::hasTable('modules')) {
            $fallback = [];
            foreach (array_keys((array) config('madrasa.modules', [])) as $key) {
                $fallback[(string) $key] = true;
            }

            return $this->memoryCache = $fallback;
        }

        /** @var array<string, bool> $states */
        $states = Cache::remember(self::CACHE_KEY, 3600, static function (): array {
            return Module::query()
                ->pluck('is_enabled', 'key')
                ->map(static fn (mixed $v): bool => (bool) $v)
                ->all();
        });

        return $this->memoryCache = $states;
    }

    public function setEnabled(string $moduleKey, bool $enabled): Module
    {
        $module = Module::query()->where('key', $moduleKey)->firstOrFail();

        if (! $enabled && $module->is_core) {
            throw new DomainException(__('madrasa.modules.cannot_disable_core'));
        }

        if (! $enabled) {
            $dependents = Module::query()
                ->where('is_enabled', true)
                ->where('key', '!=', $moduleKey)
                ->get()
                ->filter(static fn (Module $m): bool => in_array($moduleKey, (array) $m->depends_on, true));

            if ($dependents->isNotEmpty()) {
                $names = $dependents->map(static fn (Module $m): string => $m->localizedName())->implode(', ');

                throw new DomainException(
                    __('madrasa.modules.has_enabled_dependents', ['dependents' => $names])
                );
            }
        }

        if ($enabled) {
            foreach ((array) $module->depends_on as $dependencyKey) {
                if (! $this->isEnabled((string) $dependencyKey)) {
                    throw new DomainException(
                        __('madrasa.modules.dependency_disabled', ['dependency' => (string) $dependencyKey])
                    );
                }
            }
        }

        $module->update(['is_enabled' => $enabled]);
        $this->flushCache();

        return $module;
    }

    public function flushCache(): void
    {
        $this->memoryCache = null;
        Cache::forget(self::CACHE_KEY);
    }
}
