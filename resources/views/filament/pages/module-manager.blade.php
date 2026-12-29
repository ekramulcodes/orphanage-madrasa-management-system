<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($this->modules as $module)
            <div class="flex flex-col justify-between rounded-xl border border-gray-200 bg-white p-5 shadow-xs dark:border-gray-800 dark:bg-gray-900">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center rounded-md bg-emerald-100 px-2 py-0.5 text-xs font-bold text-emerald-800 dark:bg-emerald-900 dark:text-emerald-200">
                            {{ $module->code }}
                        </span>
                        <span class="text-xs font-medium {{ $module->is_enabled ? 'text-emerald-600' : 'text-gray-400' }}">
                            {{ $module->is_enabled ? 'Enabled' : 'Disabled' }}
                        </span>
                    </div>
                    <h3 class="mt-2 text-base font-semibold text-gray-900 dark:text-white">
                        {{ $module->localizedName() }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                        {{ $module->localizedDescription() }}
                    </p>
                    @if (! empty($module->depends_on))
                        <p class="mt-2 text-[11px] text-amber-700 dark:text-amber-400">
                            Depends on: {{ implode(', ', $module->depends_on) }}
                        </p>
                    @endif
                </div>

                <div class="mt-4 flex items-center justify-between border-t border-gray-100 pt-3 dark:border-gray-800">
                    <span class="text-xs text-gray-500">Key: <code>{{ $module->key }}</code></span>
                    @if ($module->is_core)
                        <span class="rounded bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600 dark:bg-gray-800 dark:text-gray-300">Core</span>
                    @else
                        <x-filament::button
                            wire:click="toggleModule('{{ $module->key }}')"
                            size="sm"
                            :color="$module->is_enabled ? 'danger' : 'success'"
                        >
                            {{ $module->is_enabled ? 'Disable' : 'Enable' }}
                        </x-filament::button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</x-filament-panels::page>
