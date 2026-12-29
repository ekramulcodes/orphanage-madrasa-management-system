<x-filament-panels::page>
    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-xs dark:border-gray-800 dark:bg-gray-900">
        <table class="min-w-full divide-y divide-gray-200 text-xs dark:divide-gray-800">
            <thead class="bg-gray-50 dark:bg-gray-950">
                <tr>
                    <th class="sticky left-0 z-10 bg-gray-50 px-4 py-3 text-left font-semibold text-gray-700 dark:bg-gray-950 dark:text-gray-200">
                        Permission (Enabled Modules Only)
                    </th>
                    @foreach ($this->roles as $role)
                        <th class="px-3 py-3 text-center font-semibold text-gray-700 dark:text-gray-200 whitespace-nowrap">
                            {{ $role->name }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                @foreach ($this->groupedPermissions as $group => $permissions)
                    <tr class="bg-emerald-50/70 dark:bg-emerald-950/40">
                        <td colspan="{{ $this->roles->count() + 1 }}" class="px-4 py-2 font-bold uppercase tracking-wider text-emerald-900 dark:text-emerald-300">
                            {{ $group }}
                        </td>
                    </tr>
                    @foreach ($permissions as $permission)
                        <tr class="hover:bg-gray-50/60 dark:hover:bg-gray-800/40">
                            <td class="sticky left-0 bg-white px-4 py-2 font-mono text-gray-800 dark:bg-gray-900 dark:text-gray-200">
                                {{ $permission->name }}
                            </td>
                            @foreach ($this->roles as $role)
                                @php
                                    $has = $role->name === 'Super Admin' || $role->permissions->contains('id', $permission->id);
                                @endphp
                                <td class="px-3 py-2 text-center">
                                    <button
                                        type="button"
                                        wire:click="togglePermission({{ $role->id }}, {{ $permission->id }})"
                                        @disabled($role->name === 'Super Admin')
                                        class="inline-flex h-6 w-6 items-center justify-center rounded-md border text-xs font-bold transition {{ $has ? 'border-emerald-700 bg-emerald-700 text-white' : 'border-gray-300 bg-white text-gray-400 dark:border-gray-700 dark:bg-gray-800' }} disabled:opacity-60"
                                        title="{{ $role->name }}: {{ $permission->name }}"
                                    >
                                        {{ $has ? '✓' : '—' }}
                                    </button>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
</x-filament-panels::page>
