<x-filament-panels::page>
    <div class="mb-4 flex gap-2">
        <x-filament::button
            wire:click="$set('activeTab', 'activity')"
            :color="$activeTab === 'activity' ? 'primary' : 'gray'"
        >
            System Activity Log
        </x-filament::button>
        <x-filament::button
            wire:click="$set('activeTab', 'sensitive_files')"
            :color="$activeTab === 'sensitive_files' ? 'primary' : 'gray'"
        >
            Sensitive File Access Log (Child Protection)
        </x-filament::button>
    </div>

    @if ($activeTab === 'activity')
        <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-xs dark:border-gray-800 dark:bg-gray-900">
            <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                <thead class="bg-gray-50 dark:bg-gray-950">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Time</th>
                        <th class="px-4 py-3 text-left font-semibold">User</th>
                        <th class="px-4 py-3 text-left font-semibold">Event</th>
                        <th class="px-4 py-3 text-left font-semibold">Subject</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($this->activities as $activity)
                        <tr>
                            <td class="px-4 py-2.5 text-xs text-gray-500">{{ $activity->created_at?->format('d M Y H:i') }}</td>
                            <td class="px-4 py-2.5 font-medium">{{ $activity->causer?->name ?? 'System' }}</td>
                            <td class="px-4 py-2.5">{{ $activity->description }}</td>
                            <td class="px-4 py-2.5 text-xs font-mono text-gray-600">
                                {{ class_basename((string) $activity->subject_type) }} #{{ $activity->subject_id }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-gray-500">{{ __('madrasa.app.empty_state') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @else
        <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-xs dark:border-gray-800 dark:bg-gray-900">
            <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                <thead class="bg-gray-50 dark:bg-gray-950">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Viewed At</th>
                        <th class="px-4 py-3 text-left font-semibold">User</th>
                        <th class="px-4 py-3 text-left font-semibold">File</th>
                        <th class="px-4 py-3 text-left font-semibold">Action</th>
                        <th class="px-4 py-3 text-left font-semibold">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($this->fileLogs as $log)
                        <tr>
                            <td class="px-4 py-2.5 text-xs text-gray-500">{{ $log->viewed_at?->format('d M Y H:i:s') }}</td>
                            <td class="px-4 py-2.5 font-medium">{{ $log->user?->name ?? 'Unknown' }}</td>
                            <td class="px-4 py-2.5 text-xs font-mono">{{ $log->media?->original_name }}</td>
                            <td class="px-4 py-2.5 uppercase text-xs">{{ $log->action }}</td>
                            <td class="px-4 py-2.5 text-xs">{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">{{ __('madrasa.app.empty_state') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</x-filament-panels::page>
