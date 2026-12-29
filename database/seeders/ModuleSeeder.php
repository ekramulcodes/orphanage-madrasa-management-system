<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Module;
use App\Support\ModuleRegistry;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        foreach ((array) config('madrasa.modules', []) as $key => $meta) {
            Module::query()->updateOrCreate(
                ['key' => $key],
                [
                    'code' => $meta['code'],
                    'name_bn' => $meta['name_bn'],
                    'name_en' => $meta['name_en'],
                    'description_bn' => $meta['description_bn'] ?? null,
                    'description_en' => $meta['description_en'] ?? null,
                    'is_core' => (bool) ($meta['is_core'] ?? false),
                    'depends_on' => $meta['depends_on'] ?? [],
                    'sort_order' => (int) ($meta['sort_order'] ?? 0),
                ]
            );
        }

        app(ModuleRegistry::class)->flushCache();
    }
}
